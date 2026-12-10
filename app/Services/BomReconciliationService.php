<?php

namespace App\Services;

use App\Enums\ComparisonStage;
use App\Enums\ProposalItemChangeOption;
use App\Enums\ProposalStatus;
use App\Enums\SapSourceType;
use App\Enums\WorkflowAction;
use App\Models\BomChangeProposal;
use App\Models\BomComparisonLog;
use App\Models\BomWorkflowHistory;
use App\Models\SapBomSnapshot;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class BomReconciliationService
{
    public function __construct(
        private readonly SapBomImportService $importService
    ) {}

    public function uploadSapResult(
        BomChangeProposal $proposal,
        UploadedFile $file,
        string $targetChangeNo,
        User $actor
    ): BomChangeProposal {
        return DB::transaction(function () use ($proposal, $file, $targetChangeNo, $actor): BomChangeProposal {
            $updatedSnapshot = $this->importService->importFromFile(
                $file,
                SapSourceType::SapUpdated,
                $actor,
                $targetChangeNo
            );

            $proposal->update([
                'updated_sap_snapshot_id' => $updatedSnapshot->id,
                'target_change_no' => $targetChangeNo,
                'status' => ProposalStatus::SapReconciliationPending,
            ]);

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $proposal->id,
                'actor_id' => $actor->id,
                'actor_role' => $actor->role,
                'action' => WorkflowAction::UploadSapResult,
                'comment' => "Upload hasil BoM SAP terbaru dengan Change No: {$targetChangeNo}.",
                'created_at' => now(),
            ]);

            return $this->compare($proposal, $actor);
        });
    }

    /**
     * Compare SAP actual snapshot against proposal items (and base snapshot).
     */
    public function compare(BomChangeProposal $proposal, User $actor): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $actor): BomChangeProposal {
            $proposal->load(['items', 'updatedSapSnapshot.items', 'baseSnapshot.items']);

            /** @var SapBomSnapshot|null $sapSnapshot */
            $sapSnapshot = $proposal->updatedSapSnapshot;
            if (! $sapSnapshot) {
                return $proposal;
            }

            $proposal->comparisonLogs()
                ->whereIn('comparison_stage', [
                    ComparisonStage::SapActualVsProposal,
                    ComparisonStage::SapActualVsBase,
                ])
                ->delete();

            $sapItemsByKey = $sapSnapshot->items->keyBy(
                fn ($item): string => $item->item_no.'|'.$item->component_id
            );

            $allMatched = true;

            foreach ($proposal->items as $propItem) {
                if (in_array($propItem->change_option, [ProposalItemChangeOption::Delete, ProposalItemChangeOption::Discontinue], true)) {
                    $existsInSap = $sapItemsByKey->has($propItem->item_no.'|'.$propItem->component_id);
                    $isMatched = ! $existsInSap;
                    if (! $isMatched) {
                        $allMatched = false;
                    }

                    BomComparisonLog::create([
                        'bom_change_proposal_id' => $proposal->id,
                        'comparison_stage' => ComparisonStage::SapActualVsProposal,
                        'item_no' => $propItem->item_no,
                        'component_id' => $propItem->component_id,
                        'field_name' => 'item_presence',
                        'old_value' => $propItem->change_option->value,
                        'new_value' => $existsInSap ? 'MASIH ADA DI SAP' : 'TERHAPUS DI SAP',
                        'comparison_remark' => $isMatched ? 'Matched' : 'Mismatch',
                        'is_matched' => $isMatched,
                        'created_by' => $actor->id,
                        'created_at' => now(),
                    ]);

                    continue;
                }

                $sapItem = $sapItemsByKey->get($propItem->item_no.'|'.$propItem->component_id);

                if (! $sapItem) {
                    $allMatched = false;
                    BomComparisonLog::create([
                        'bom_change_proposal_id' => $proposal->id,
                        'comparison_stage' => ComparisonStage::SapActualVsProposal,
                        'item_no' => $propItem->item_no,
                        'component_id' => $propItem->component_id,
                        'field_name' => 'item_presence',
                        'old_value' => (string) $propItem->quantity.' '.$propItem->uom,
                        'new_value' => 'TIDAK DITEMUKAN DI SAP',
                        'comparison_remark' => 'Mismatch',
                        'is_matched' => false,
                        'created_by' => $actor->id,
                        'created_at' => now(),
                    ]);

                    continue;
                }

                $qtyMatched = abs((float) $propItem->quantity - (float) $sapItem->quantity) <= 0.0001;
                $uomMatched = strtoupper($propItem->uom) === strtoupper($sapItem->uom);
                $isMatched = $qtyMatched && $uomMatched;

                if (! $isMatched) {
                    $allMatched = false;
                }

                BomComparisonLog::create([
                    'bom_change_proposal_id' => $proposal->id,
                    'comparison_stage' => ComparisonStage::SapActualVsProposal,
                    'item_no' => $propItem->item_no,
                    'component_id' => $propItem->component_id,
                    'field_name' => 'quantity',
                    'old_value' => (string) $propItem->quantity.' '.$propItem->uom,
                    'new_value' => (string) $sapItem->quantity.' '.$sapItem->uom,
                    'comparison_remark' => $isMatched ? 'Matched' : 'Mismatch',
                    'is_matched' => $isMatched,
                    'created_by' => $actor->id,
                    'created_at' => now(),
                ]);
            }

            $proposal->update([
                'status' => $allMatched
                    ? ProposalStatus::SapReconciliationPending
                    : ProposalStatus::SapMismatch,
            ]);

            return $proposal->fresh(['comparisonLogs', 'updatedSapSnapshot.items']);
        });
    }

    public function markMatched(BomChangeProposal $proposal, User $actor, ?string $comment = null): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $actor, $comment): BomChangeProposal {
            $proposal->update([
                'status' => ProposalStatus::ReadyForActivation,
            ]);

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $proposal->id,
                'actor_id' => $actor->id,
                'actor_role' => $actor->role,
                'action' => WorkflowAction::MarkMatched,
                'comment' => $comment ?: 'Hasil update SAP dikonfirmasi sesuai dengan proposal.',
                'created_at' => now(),
            ]);

            return $proposal->fresh();
        });
    }

    public function markMismatch(BomChangeProposal $proposal, User $actor, string $comment): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $actor, $comment): BomChangeProposal {
            $proposal->update([
                'status' => ProposalStatus::SapMismatch,
            ]);

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $proposal->id,
                'actor_id' => $actor->id,
                'actor_role' => $actor->role,
                'action' => WorkflowAction::MarkMismatch,
                'comment' => $comment,
                'created_at' => now(),
            ]);

            return $proposal->fresh();
        });
    }

    public function sendToActivation(BomChangeProposal $proposal, User $actor, ?string $comment = null): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $actor, $comment): BomChangeProposal {
            $proposal->update([
                'status' => ProposalStatus::Completed,
            ]);

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $proposal->id,
                'actor_id' => $actor->id,
                'actor_role' => $actor->role,
                'action' => WorkflowAction::SendToActivation,
                'comment' => $comment ?: 'Task dikirim ke tim Activation. Proses selesai.',
                'created_at' => now(),
            ]);

            return $proposal->fresh();
        });
    }
}
