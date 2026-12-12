<?php

namespace App\Models;

use App\Enums\ComparisonStage;
use App\Enums\ProposalItemChangeOption;
use Database\Factories\BomComparisonLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'bom_change_proposal_id',
    'comparison_stage',
    'item_no',
    'component_id',
    'field_name',
    'old_value',
    'new_value',
    'comparison_remark',
    'is_matched',
    'created_by',
    'created_at',
])]
class BomComparisonLog extends Model
{
    /** @use HasFactory<BomComparisonLogFactory> */
    use HasFactory;

    public const ?string UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'comparison_stage' => ComparisonStage::class,
            'is_matched' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(BomChangeProposal::class, 'bom_change_proposal_id');
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'component_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function readableFieldName(): string
    {
        return match ($this->field_name) {
            'change_option' => 'Opsi',
            'quantity' => 'Qty',
            'uom' => 'UoM',
            'component_id' => 'Komponen',
            'item_category' => 'ICt',
            'item_status' => 'Status Item',
            'item_presence' => 'Keberadaan Item',
            default => (string) ($this->field_name ?? '-'),
        };
    }

    public function formatValue(?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        $option = ProposalItemChangeOption::tryFrom($value);
        if ($option !== null) {
            return $option->label();
        }

        if (preg_match('/^(ADD|DELETE|CHANGE_QTY|DISCONTINUE|REACTIVE)\s+\((.+)\)$/', $value, $matches) === 1) {
            $opt = ProposalItemChangeOption::tryFrom($matches[1]);
            if ($opt !== null) {
                return "{$opt->label()} ({$matches[2]})";
            }
        }

        return match ($value) {
            'TERHAPUS DI SAP' => 'Terhapus di SAP',
            'MASIH ADA DI SAP' => 'Masih Ada di SAP',
            'TIDAK DITEMUKAN DI SAP' => 'Tidak Ditemukan di SAP',
            default => $value,
        };
    }

    public function recommendedAction(): string
    {
        if ($this->is_matched) {
            return 'Sudah sesuai';
        }

        if ($this->field_name === 'item_presence') {
            if ($this->new_value === 'MASIH ADA DI SAP') {
                return 'Hapus / nonaktifkan item ini di SAP';
            }

            if ($this->new_value === 'TIDAK DITEMUKAN DI SAP') {
                return "Tambahkan item ini di SAP ({$this->old_value})";
            }
        }

        if ($this->field_name === 'quantity') {
            return "Ubah Qty/UoM di SAP menjadi {$this->old_value}";
        }

        return "Sesuaikan di SAP menjadi {$this->old_value}";
    }
}
