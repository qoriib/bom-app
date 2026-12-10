<?php

namespace App\Models;

use App\Enums\ProposalStatus;
use Database\Factories\BomChangeProposalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'proposal_code',
    'base_snapshot_id',
    'updated_sap_snapshot_id',
    'target_change_no',
    'bom_no_doc',
    'product_code',
    'reference_code',
    'issued_date',
    'batch_size',
    'pack_size',
    'proposed_base_quantity',
    'proposed_base_uom',
    'notes',
    'status',
    'created_by',
    'reviewed_by',
    'reviewed_at',
    'approved_by',
    'approved_at',
])]
class BomChangeProposal extends Model
{
    /** @use HasFactory<BomChangeProposalFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'proposed_base_quantity' => 'decimal:4',
            'batch_size' => 'decimal:4',
            'issued_date' => 'date',
            'status' => ProposalStatus::class,
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function baseSnapshot(): BelongsTo
    {
        return $this->belongsTo(SapBomSnapshot::class, 'base_snapshot_id');
    }

    public function updatedSapSnapshot(): BelongsTo
    {
        return $this->belongsTo(SapBomSnapshot::class, 'updated_sap_snapshot_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BomProposalItem::class, 'bom_change_proposal_id');
    }

    public function comparisonLogs(): HasMany
    {
        return $this->hasMany(BomComparisonLog::class, 'bom_change_proposal_id');
    }

    public function workflowHistories(): HasMany
    {
        return $this->hasMany(BomWorkflowHistory::class, 'bom_change_proposal_id');
    }
}
