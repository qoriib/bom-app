<?php

namespace App\Http\Controllers;

use App\Enums\ProposalStatus;
use App\Http\Requests\RejectDecisionRequest;
use App\Http\Requests\UploadSapResultRequest;
use App\Http\Requests\WorkflowDecisionRequest;
use App\Models\BomChangeProposal;
use App\Services\BomReconciliationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BomReconciliationController extends Controller
{
    public function __construct(
        private readonly BomReconciliationService $reconciliationService
    ) {}

    public function show(BomChangeProposal $proposal): View
    {
        $proposal->load([
            'baseSnapshot.material',
            'baseSnapshot.items.component',
            'updatedSapSnapshot.items.component',
            'items.component',
            'comparisonLogs.component',
            'workflowHistories.actor',
            'creator',
            'reviewer',
            'approver',
        ]);

        return view('reconciliations.show', compact('proposal'));
    }

    public function uploadSapResult(UploadSapResultRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        $allowedStatuses = [
            ProposalStatus::Approved,
            ProposalStatus::SapReconciliationPending,
            ProposalStatus::SapMismatch,
        ];

        if (! in_array($proposal->status, $allowedStatuses, true)) {
            return redirect()
                ->route('reconciliations.show', $proposal)
                ->with('error', 'Upload hasil SAP hanya diperbolehkan setelah proposal disetujui (APPROVED / SAP_RECONCILIATION_PENDING / SAP_MISMATCH).');
        }

        $validated = $request->validated();

        $this->reconciliationService->uploadSapResult(
            $proposal,
            $request->file('file'),
            $validated['target_change_no'],
            $request->user()
        );

        return redirect()
            ->route('reconciliations.show', $proposal)
            ->with('success', 'Hasil BoM SAP terbaru berhasil diupload dan dibandingkan otomatis.');
    }

    public function compare(WorkflowDecisionRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if (! $proposal->updated_sap_snapshot_id) {
            return redirect()
                ->route('reconciliations.show', $proposal)
                ->with('error', 'Upload hasil BoM SAP terbaru terlebih dahulu sebelum membandingkan.');
        }

        $this->reconciliationService->compare($proposal, $request->user());

        return redirect()
            ->route('reconciliations.show', $proposal)
            ->with('success', 'Perbandingan otomatis SAP Actual vs Proposal selesai dijalankan.');
    }

    public function markMatched(WorkflowDecisionRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if (! $proposal->updated_sap_snapshot_id) {
            return redirect()
                ->route('reconciliations.show', $proposal)
                ->with('error', 'Hasil BoM SAP terbaru belum diupload.');
        }

        if (! in_array($proposal->status, [ProposalStatus::SapReconciliationPending, ProposalStatus::SapMismatch], true)) {
            return redirect()
                ->route('reconciliations.show', $proposal)
                ->with('error', 'Status proposal tidak valid untuk ditandai sesuai.');
        }

        $this->reconciliationService->markMatched(
            $proposal,
            $request->user(),
            $request->validated('comment')
        );

        return redirect()
            ->route('reconciliations.show', $proposal)
            ->with('success', 'Hasil SAP ditandai sesuai proposal dan siap untuk aktivasi.');
    }

    public function markMismatch(RejectDecisionRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if (! $proposal->updated_sap_snapshot_id) {
            return redirect()
                ->route('reconciliations.show', $proposal)
                ->with('error', 'Hasil BoM SAP terbaru belum diupload.');
        }

        $this->reconciliationService->markMismatch(
            $proposal,
            $request->user(),
            $request->validated('comment')
        );

        return redirect()
            ->route('reconciliations.show', $proposal)
            ->with('success', 'Proposal ditandai SAP_MISMATCH untuk perbaikan di SAP.');
    }

    public function sendToActivation(WorkflowDecisionRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if ($proposal->status !== ProposalStatus::ReadyForActivation) {
            return redirect()
                ->route('reconciliations.show', $proposal)
                ->with('error', 'Hanya proposal berstatus READY_FOR_ACTIVATION yang dapat dikirim ke Activation.');
        }

        $this->reconciliationService->sendToActivation(
            $proposal,
            $request->user(),
            $request->validated('comment')
        );

        return redirect()
            ->route('reconciliations.show', $proposal)
            ->with('success', "Proposal {$proposal->proposal_code} telah dikirim ke Activation (COMPLETED).");
    }

    public function exportAuditTrail(Request $request, BomChangeProposal $proposal): View|StreamedResponse
    {
        $validated = $request->validate([
            'format' => ['nullable', Rule::in(['pdf', 'html', 'csv'])],
        ]);

        $proposal->load([
            'baseSnapshot.material',
            'baseSnapshot.items.component',
            'updatedSapSnapshot.items.component',
            'items.component',
            'comparisonLogs.component',
            'workflowHistories.actor',
            'creator',
            'reviewer',
            'approver',
        ]);

        if (($validated['format'] ?? null) === 'csv') {
            $filename = "audit-trail-{$proposal->proposal_code}.csv";

            return response()->streamDownload(function () use ($proposal): void {
                $out = fopen('php://output', 'wb');
                if ($out === false) {
                    return;
                }

                fputcsv($out, [
                    'Proposal Code',
                    'Product Code',
                    'Product Name',
                    'BOM No',
                    'Target Change No',
                    'Item No',
                    'Component Code',
                    'Component Name',
                    'ICt',
                    'Qty',
                    'UoM',
                    'Change Option',
                    'Change Status',
                    'Remark',
                ]);

                foreach ($proposal->items as $item) {
                    fputcsv($out, [
                        $proposal->proposal_code,
                        $proposal->baseSnapshot->material->material_code,
                        $proposal->baseSnapshot->material->material_number,
                        $proposal->baseSnapshot->bom_number,
                        $proposal->target_change_no,
                        $item->item_no,
                        $item->component->material_code,
                        $item->bom_component_name,
                        $item->item_category,
                        $item->quantity,
                        $item->uom,
                        $item->change_option->value,
                        $item->change_status->value,
                        $item->item_remark,
                    ]);
                }

                fclose($out);
            }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        return view('reconciliations.audit-trail-pdf', compact('proposal'));
    }
}
