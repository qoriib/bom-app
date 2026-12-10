<?php

namespace App\Services;

use App\Enums\ComparisonStage;
use App\Enums\ProposalItemChangeOption;
use App\Enums\ProposalItemChangeStatus;
use App\Enums\ProposalStatus;
use App\Enums\WorkflowAction;
use App\Models\BomChangeProposal;
use App\Models\BomComparisonLog;
use App\Models\BomProposalItem;
use App\Models\BomWorkflowHistory;
use App\Models\Material;
use App\Models\SapBomSnapshot;
use App\Models\SapBomSnapshotItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BomProposalService
{
    /**
     * Create a new BoM change proposal from a base SAP snapshot.
     *
     * @param  array<string, mixed>  $data
     */
    public function createProposal(array $data, User $creator): BomChangeProposal
    {
        return DB::transaction(function () use ($data, $creator): BomChangeProposal {
            $snapshot = SapBomSnapshot::with(['material', 'items'])->findOrFail($data['base_snapshot_id']);

            $proposal = BomChangeProposal::create([
                'proposal_code' => $this->generateProposalCode(),
                'base_snapshot_id' => $snapshot->id,
                'target_change_no' => $data['target_change_no'] ?? null,
                'bom_no_doc' => $data['bom_no_doc'] ?? $snapshot->bom_number,
                'product_code' => $data['product_code'] ?? $snapshot->material->material_code,
                'reference_code' => $data['reference_code'] ?? null,
                'issued_date' => $data['issued_date'] ?? now()->toDateString(),
                'batch_size' => $data['batch_size'] ?? ($data['proposed_base_quantity'] ?? $snapshot->base_quantity),
                'pack_size' => $data['pack_size'] ?? null,
                'proposed_base_quantity' => $data['proposed_base_quantity'] ?? $snapshot->base_quantity,
                'proposed_base_uom' => $data['proposed_base_uom'] ?? $snapshot->base_uom,
                'notes' => $data['notes'] ?? null,
                'status' => ProposalStatus::Draft,
                'created_by' => $creator->id,
            ]);

            $this->syncItemsAndComparisonLogs($proposal, $snapshot, $data['items'] ?? [], $creator);

            return $proposal->load(['items.component', 'baseSnapshot.material']);
        });
    }

    /**
     * Update an existing draft or revision-needed BoM change proposal.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProposal(BomChangeProposal $proposal, array $data, User $actor): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $data, $actor): BomChangeProposal {
            $proposal->loadMissing('baseSnapshot.items');

            $proposal->update([
                'target_change_no' => $data['target_change_no'] ?? $proposal->target_change_no,
                'bom_no_doc' => $data['bom_no_doc'] ?? $proposal->bom_no_doc,
                'product_code' => $data['product_code'] ?? $proposal->product_code,
                'reference_code' => $data['reference_code'] ?? $proposal->reference_code,
                'issued_date' => $data['issued_date'] ?? $proposal->issued_date,
                'batch_size' => $data['batch_size'] ?? $proposal->batch_size,
                'pack_size' => $data['pack_size'] ?? $proposal->pack_size,
                'proposed_base_quantity' => $data['proposed_base_quantity'] ?? $proposal->proposed_base_quantity,
                'proposed_base_uom' => $data['proposed_base_uom'] ?? $proposal->proposed_base_uom,
                'notes' => $data['notes'] ?? $proposal->notes,
            ]);

            $this->syncItemsAndComparisonLogs($proposal, $proposal->baseSnapshot, $data['items'] ?? [], $actor);

            return $proposal->fresh(['items.component', 'baseSnapshot.material']);
        });
    }

    /**
     * Submit proposal to Reviewer.
     */
    public function submitToReviewer(BomChangeProposal $proposal, User $actor, ?string $comment = null): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $actor, $comment): BomChangeProposal {
            $proposal->update([
                'status' => ProposalStatus::SubmittedToReviewer,
            ]);

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $proposal->id,
                'actor_id' => $actor->id,
                'actor_role' => $actor->role,
                'action' => WorkflowAction::Submit,
                'comment' => $comment ?: 'Proposal dikirim ke Reviewer untuk diperiksa.',
                'created_at' => now(),
            ]);

            return $proposal->fresh();
        });
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function syncItemsAndComparisonLogs(
        BomChangeProposal $proposal,
        SapBomSnapshot $baseSnapshot,
        array $items,
        User $actor
    ): void {
        $proposal->items()->delete();
        $proposal->comparisonLogs()
            ->where('comparison_stage', ComparisonStage::ProposalVsBase)
            ->delete();

        $baseItemsById = $baseSnapshot->items->keyBy('id');
        $materialsById = Material::whereIn(
            'id',
            collect($items)->pluck('component_id')->filter()->unique()->all()
        )->get()->keyBy('id');

        foreach ($items as $itemData) {
            /** @var SapBomSnapshotItem|null $originalItem */
            $originalItem = ! empty($itemData['original_snapshot_item_id'])
                ? $baseItemsById->get((int) $itemData['original_snapshot_item_id'])
                : null;

            $component = $materialsById->get((int) $itemData['component_id']);
            $changeOption = ProposalItemChangeOption::tryFrom((string) ($itemData['change_option'] ?? 'NONE'))
                ?? ProposalItemChangeOption::None;

            $isChanged = $this->detectItemChange($originalItem, $itemData, $changeOption);

            if ($isChanged && $changeOption === ProposalItemChangeOption::None) {
                $changeOption = $originalItem === null
                    ? ProposalItemChangeOption::Add
                    : ProposalItemChangeOption::ChangeQty;
            }

            $changeStatus = $isChanged
                ? ProposalItemChangeStatus::Change
                : ProposalItemChangeStatus::NoChange;

            $autoRemark = $isChanged ? 'Change' : 'No Change';
            $isDeletedComponent = in_array($changeOption, [
                ProposalItemChangeOption::Delete,
                ProposalItemChangeOption::Discontinue,
            ], true);

            $headerCode = $proposal->product_code ?? $baseSnapshot->material->material_code;
            $componentCode = $component?->material_code ?? (string) $itemData['component_id'];
            $itemNo = (string) $itemData['item_no'];
            $itemQty = (float) $itemData['quantity'];
            $itemUom = (string) $itemData['uom'];
            $combineKey = "{$headerCode}|{$itemNo}|{$componentCode}|".number_format($itemQty, 4, '.', '')."|{$itemUom}";

            $proposalItem = BomProposalItem::create([
                'bom_change_proposal_id' => $proposal->id,
                'original_snapshot_item_id' => $originalItem?->id,
                'item_no' => $itemNo,
                'item_id_code' => $itemData['item_id_code'] ?? $originalItem?->item_id_code,
                'component_id' => (int) $itemData['component_id'],
                'bom_component_name' => $itemData['bom_component_name'] ?? $component?->material_number ?? '',
                'item_category' => $itemData['item_category'] ?? 'L',
                'quantity' => $itemQty,
                'uom' => $itemUom,
                'item_change_no' => $itemData['item_change_no'] ?? $proposal->target_change_no,
                'storage_location' => $itemData['storage_location'] ?? $originalItem?->storage_location,
                'alt_item' => $itemData['alt_item'] ?? $originalItem?->alt_item,
                'alt_item_group' => $itemData['alt_item_group'] ?? $originalItem?->item_group,
                'item_group' => $itemData['item_group'] ?? $originalItem?->item_group,
                'strategy' => $itemData['strategy'] ?? $originalItem?->strategy,
                'priority' => $itemData['priority'] ?? $originalItem?->priority,
                'usage_probability' => $itemData['usage_probability'] ?? $originalItem?->usage_probability,
                'combine_key' => $combineKey,
                'change_status' => $changeStatus,
                'auto_remark' => $autoRemark,
                'change_option' => $changeOption,
                'option_code' => $changeOption->optionCode(),
                'item_remark' => $itemData['item_remark'] ?? null,
                'is_deleted_component' => $isDeletedComponent,
            ]);

            $this->recordProposalComparisonLogs($proposal, $originalItem, $proposalItem, $actor);
        }
    }

    /**
     * @param  array<string, mixed>  $itemData
     */
    private function detectItemChange(
        ?SapBomSnapshotItem $originalItem,
        array $itemData,
        ProposalItemChangeOption $changeOption
    ): bool {
        if ($changeOption !== ProposalItemChangeOption::None) {
            return true;
        }

        if ($originalItem === null) {
            return true;
        }

        if ((int) $originalItem->component_id !== (int) $itemData['component_id']) {
            return true;
        }

        if (abs((float) $originalItem->quantity - (float) $itemData['quantity']) > 0.0001) {
            return true;
        }

        if (strtoupper((string) $originalItem->uom) !== strtoupper((string) $itemData['uom'])) {
            return true;
        }

        if (strtoupper((string) $originalItem->item_category) !== strtoupper((string) ($itemData['item_category'] ?? 'L'))) {
            return true;
        }

        return false;
    }

    private function recordProposalComparisonLogs(
        BomChangeProposal $proposal,
        ?SapBomSnapshotItem $originalItem,
        BomProposalItem $proposalItem,
        User $actor
    ): void {
        if ($originalItem === null) {
            BomComparisonLog::create([
                'bom_change_proposal_id' => $proposal->id,
                'comparison_stage' => ComparisonStage::ProposalVsBase,
                'item_no' => $proposalItem->item_no,
                'component_id' => $proposalItem->component_id,
                'field_name' => 'item_status',
                'old_value' => null,
                'new_value' => sprintf('%s (%s %s)', $proposalItem->change_option->value, $proposalItem->quantity, $proposalItem->uom),
                'comparison_remark' => 'Change',
                'is_matched' => false,
                'created_by' => $actor->id,
                'created_at' => now(),
            ]);

            return;
        }

        $fields = [
            'quantity' => [(string) $originalItem->quantity, (string) $proposalItem->quantity],
            'uom' => [$originalItem->uom, $proposalItem->uom],
            'component_id' => [(string) $originalItem->component_id, (string) $proposalItem->component_id],
            'item_category' => [$originalItem->item_category, $proposalItem->item_category],
        ];

        foreach ($fields as $fieldName => [$oldValue, $newValue]) {
            if ($oldValue !== $newValue) {
                BomComparisonLog::create([
                    'bom_change_proposal_id' => $proposal->id,
                    'comparison_stage' => ComparisonStage::ProposalVsBase,
                    'item_no' => $proposalItem->item_no,
                    'component_id' => $proposalItem->component_id,
                    'field_name' => $fieldName,
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                    'comparison_remark' => 'Change',
                    'is_matched' => false,
                    'created_by' => $actor->id,
                    'created_at' => now(),
                ]);
            }
        }

        if ($proposalItem->change_option !== ProposalItemChangeOption::None && $proposalItem->change_status === ProposalItemChangeStatus::Change) {
            BomComparisonLog::create([
                'bom_change_proposal_id' => $proposal->id,
                'comparison_stage' => ComparisonStage::ProposalVsBase,
                'item_no' => $proposalItem->item_no,
                'component_id' => $proposalItem->component_id,
                'field_name' => 'change_option',
                'old_value' => 'NONE',
                'new_value' => $proposalItem->change_option->value,
                'comparison_remark' => 'Change',
                'is_matched' => false,
                'created_by' => $actor->id,
                'created_at' => now(),
            ]);
        }
    }

    private function generateProposalCode(): string
    {
        $prefix = 'PROP-'.now()->format('Y').'-';
        $latest = BomChangeProposal::where('proposal_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('proposal_code');

        $nextNumber = 1;
        if (is_string($latest) && preg_match('/(\d+)$/', $latest, $matches) === 1) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
