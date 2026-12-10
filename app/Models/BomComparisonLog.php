<?php

namespace App\Models;

use App\Enums\ComparisonStage;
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
}
