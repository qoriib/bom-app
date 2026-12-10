<?php

namespace App\Http\Controllers;

use App\Enums\ProposalStatus;
use App\Http\Requests\RejectDecisionRequest;
use App\Http\Requests\WorkflowDecisionRequest;
use App\Models\BomChangeProposal;
use App\Services\BomWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BomReviewController extends Controller
{
    public function __construct(
        private readonly BomWorkflowService $workflowService
    ) {}

    public function index(): View
    {
        $proposals = BomChangeProposal::with([
            'baseSnapshot.material',
            'creator',
        ])
            ->withCount('items')
            ->where('status', ProposalStatus::SubmittedToReviewer)
            ->latest()
            ->paginate(15);

        return view('reviews.index', compact('proposals'));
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
        ]);

        return view('reviews.show', compact('proposal'));
    }

    public function approve(WorkflowDecisionRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if ($proposal->status !== ProposalStatus::SubmittedToReviewer) {
            return redirect()
                ->route('reviews.show', $proposal)
                ->with('error', 'Proposal tidak berada pada antrean Reviewer.');
        }

        $this->workflowService->reviewApprove(
            $proposal,
            $request->user(),
            $request->validated('comment')
        );

        return redirect()
            ->route('reviews.index')
            ->with('success', "Proposal {$proposal->proposal_code} disetujui dan diteruskan ke Approver (Head of SC).");
    }

    public function reject(RejectDecisionRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if ($proposal->status !== ProposalStatus::SubmittedToReviewer) {
            return redirect()
                ->route('reviews.show', $proposal)
                ->with('error', 'Proposal tidak berada pada antrean Reviewer.');
        }

        $this->workflowService->reviewReject(
            $proposal,
            $request->user(),
            $request->validated('comment')
        );

        return redirect()
            ->route('reviews.index')
            ->with('success', "Proposal {$proposal->proposal_code} dikembalikan untuk revisi.");
    }
}
