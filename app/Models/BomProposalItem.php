<?php

namespace App\Models;

use App\Enums\ProposalItemChangeOption;
use App\Enums\ProposalItemChangeStatus;
use Database\Factories\BomProposalItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'bom_change_proposal_id',
    'original_snapshot_item_id',
    'item_no',
    'item_id_code',
    'component_id',
    'bom_component_name',
    'item_category',
    'quantity',
    'uom',
    'item_change_no',
    'storage_location',
    'alt_item',
    'alt_item_group',
    'item_group',
    'strategy',
    'priority',
    'usage_probability',
    'combine_key',
    'change_status',
    'auto_remark',
    'change_option',
    'option_code',
    'item_remark',
    'is_deleted_component',
])]
class BomProposalItem extends Model
{
    /** @use HasFactory<BomProposalItemFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'usage_probability' => 'decimal:2',
            'change_status' => ProposalItemChangeStatus::class,
            'change_option' => ProposalItemChangeOption::class,
            'is_deleted_component' => 'boolean',
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(BomChangeProposal::class, 'bom_change_proposal_id');
    }

    public function originalSnapshotItem(): BelongsTo
    {
        return $this->belongsTo(SapBomSnapshotItem::class, 'original_snapshot_item_id');
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'component_id');
    }
}
