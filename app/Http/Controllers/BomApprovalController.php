<?php

namespace App\Http\Controllers;

use App\Enums\ProposalStatus;
use App\Http\Requests\RejectDecisionRequest;
use App\Http\Requests\WorkflowDecisionRequest;
use App\Models\BomChangeProposal;
use App\Services\BomWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BomApprovalController extends Controller
{
    public function __construct(
        private readonly BomWorkflowService $workflowService
    ) {}

    public function index(): View
    {
        $proposals = BomChangeProposal::with([
            'baseSnapshot.material',
            'creator',
            'reviewer',
        ])
            ->withCount('items')
            ->where('status', ProposalStatus::SubmittedToApprover)
            ->latest()
            ->paginate(15);

        return view('approvals.index', compact('proposals'));
    }

    public function show(BomChangeProposal $proposal): View
    {
        $proposal->load([
            'baseSnapshot.material',
            'baseSnapshot.items.component',
            'items.component',
            'comparisonLogs.component',
            'workflowHistories.actor',
            'creator',
            'reviewer',
        ]);

        return view('approvals.show', compact('proposal'));
    }

    public function approve(WorkflowDecisionRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if ($proposal->status !== ProposalStatus::SubmittedToApprover) {
            return redirect()
                ->route('approvals.show', $proposal)
                ->with('error', 'Proposal tidak berada pada antrean Approver.');
        }

        $this->workflowService->approve(
            $proposal,
            $request->user(),
            $request->validated('comment')
        );

        return redirect()
            ->route('approvals.index')
            ->with('success', "Proposal {$proposal->proposal_code} disetujui. Silakan lakukan perubahan di SAP.");
    }

    public function reject(RejectDecisionRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if ($proposal->status !== ProposalStatus::SubmittedToApprover) {
            return redirect()
                ->route('approvals.show', $proposal)
                ->with('error', 'Proposal tidak berada pada antrean Approver.');
        }

        $this->workflowService->approveReject(
            $proposal,
            $request->user(),
            $request->validated('comment')
        );

        return redirect()
            ->route('approvals.index')
            ->with('success', "Proposal {$proposal->proposal_code} dikembalikan untuk revisi.");
    }
}
