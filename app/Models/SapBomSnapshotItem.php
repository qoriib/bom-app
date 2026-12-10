<?php

namespace App\Models;

use Database\Factories\SapBomSnapshotItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'sap_bom_snapshot_id',
    'item_no',
    'item_id_code',
    'component_id',
    'bom_component_name',
    'item_category',
    'bom_category',
    'quantity',
    'uom',
    'item_change_no',
    'deletion_indicator',
    'strategy',
    'item_group',
    'storage_location',
    'alt_item',
    'usage_probability',
    'costing',
    'priority',
    'sap_flag',
    'combine_key',
    'valid_from',
    'valid_to',
])]
class SapBomSnapshotItem extends Model
{
    /** @use HasFactory<SapBomSnapshotItemFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'usage_probability' => 'decimal:2',
            'valid_from' => 'date',
            'valid_to' => 'date',
        ];
    }

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(SapBomSnapshot::class, 'sap_bom_snapshot_id');
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'component_id');
    }

    public function proposalItems(): HasMany
    {
        return $this->hasMany(BomProposalItem::class, 'original_snapshot_item_id');
    }
}
