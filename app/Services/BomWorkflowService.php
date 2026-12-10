<?php

namespace App\Services;

use App\Enums\ProposalStatus;
use App\Enums\WorkflowAction;
use App\Models\BomChangeProposal;
use App\Models\BomWorkflowHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BomWorkflowService
{
    public function reviewApprove(BomChangeProposal $proposal, User $actor, ?string $comment = null): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $actor, $comment): BomChangeProposal {
            $proposal->update([
                'status' => ProposalStatus::SubmittedToApprover,
                'reviewed_by' => $actor->id,
                'reviewed_at' => now(),
            ]);

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $proposal->id,
                'actor_id' => $actor->id,
                'actor_role' => $actor->role,
                'action' => WorkflowAction::ReviewApprove,
                'comment' => $comment ?: 'Disetujui oleh Reviewer, diteruskan ke Approver.',
                'created_at' => now(),
            ]);

            return $proposal->fresh();
        });
    }

    public function reviewReject(BomChangeProposal $proposal, User $actor, string $comment): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $actor, $comment): BomChangeProposal {
            $proposal->update([
                'status' => ProposalStatus::RevisionNeeded,
                'reviewed_by' => $actor->id,
                'reviewed_at' => now(),
            ]);

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $proposal->id,
                'actor_id' => $actor->id,
                'actor_role' => $actor->role,
                'action' => WorkflowAction::ReviewReject,
                'comment' => $comment,
                'created_at' => now(),
            ]);

            return $proposal->fresh();
        });
    }

    public function approve(BomChangeProposal $proposal, User $actor, ?string $comment = null): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $actor, $comment): BomChangeProposal {
            $proposal->update([
                'status' => ProposalStatus::Approved,
                'approved_by' => $actor->id,
                'approved_at' => now(),
            ]);

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $proposal->id,
                'actor_id' => $actor->id,
                'actor_role' => $actor->role,
                'action' => WorkflowAction::Approve,
                'comment' => $comment ?: 'Disetujui oleh Approver (Head of SC), siap diupdate ke SAP.',
                'created_at' => now(),
            ]);

            return $proposal->fresh();
        });
    }

    public function approveReject(BomChangeProposal $proposal, User $actor, string $comment): BomChangeProposal
    {
        return DB::transaction(function () use ($proposal, $actor, $comment): BomChangeProposal {
            $proposal->update([
                'status' => ProposalStatus::RevisionNeeded,
                'approved_by' => $actor->id,
                'approved_at' => now(),
            ]);

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $proposal->id,
                'actor_id' => $actor->id,
                'actor_role' => $actor->role,
                'action' => WorkflowAction::ApproveReject,
                'comment' => $comment,
                'created_at' => now(),
            ]);

            return $proposal->fresh();
        });
    }
}
