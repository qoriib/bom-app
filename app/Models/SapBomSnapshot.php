<?php

namespace App\Models;

use App\Enums\SapSourceType;
use Database\Factories\SapBomSnapshotFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'material_id',
    'plant',
    'bom_usage',
    'bom_number',
    'alt_bom',
    'bom_status',
    'base_quantity',
    'base_uom',
    'header_change_no',
    'bom_description',
    'valid_from',
    'valid_to',
    'source_type',
    'source_filename',
    'uploaded_by',
])]
class SapBomSnapshot extends Model
{
    /** @use HasFactory<SapBomSnapshotFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'base_quantity' => 'decimal:4',
            'valid_from' => 'date',
            'valid_to' => 'date',
            'source_type' => SapSourceType::class,
        ];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SapBomSnapshotItem::class, 'sap_bom_snapshot_id');
    }

    public function baseProposals(): HasMany
    {
        return $this->hasMany(BomChangeProposal::class, 'base_snapshot_id');
    }

    public function updatedProposals(): HasMany
    {
        return $this->hasMany(BomChangeProposal::class, 'updated_sap_snapshot_id');
    }
}
