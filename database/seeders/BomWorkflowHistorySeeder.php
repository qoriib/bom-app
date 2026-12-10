<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\WorkflowAction;
use App\Models\BomChangeProposal;
use App\Models\BomWorkflowHistory;
use App\Models\User;
use Illuminate\Database\Seeder;

class BomWorkflowHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@bomapp.test')->firstOrFail();
        $reviewer = User::where('email', 'reviewer@bomapp.test')->firstOrFail();
        $approver = User::where('email', 'approver@bomapp.test')->firstOrFail();

        $proposal1 = BomChangeProposal::where('proposal_code', 'PROP-2026-0001')->firstOrFail();
        $proposal2 = BomChangeProposal::where('proposal_code', 'PROP-2026-0002')->firstOrFail();

        $histories = [
            [
                'bom_change_proposal_id' => $proposal1->id,
                'actor_id' => $admin->id,
                'actor_role' => UserRole::Administrator,
                'action' => WorkflowAction::Submit,
                'comment' => 'Pengajuan perubahan komposisi Bulk Formula Cream A.',
                'created_at' => now()->subDays(3),
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'actor_id' => $reviewer->id,
                'actor_role' => UserRole::Reviewer,
                'action' => WorkflowAction::ReviewApprove,
                'comment' => 'Perhitungan balance formula sudah sesuai.',
                'created_at' => now()->subDays(2),
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'actor_id' => $approver->id,
                'actor_role' => UserRole::Approver,
                'action' => WorkflowAction::Approve,
                'comment' => 'Disetujui untuk diupdate ke SAP.',
                'created_at' => now()->subDay(),
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'actor_id' => $admin->id,
                'actor_role' => UserRole::Administrator,
                'action' => WorkflowAction::UploadSapResult,
                'comment' => 'Upload hasil download SAP terbaru (ECN-2026-015).',
                'created_at' => now()->subHours(7),
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'actor_id' => $admin->id,
                'actor_role' => UserRole::Administrator,
                'action' => WorkflowAction::MarkMatched,
                'comment' => 'Seluruh item SAP aktual sesuai dengan proposal.',
                'created_at' => now()->subHours(6),
            ],
            [
                'bom_change_proposal_id' => $proposal2->id,
                'actor_id' => $admin->id,
                'actor_role' => UserRole::Administrator,
                'action' => WorkflowAction::Submit,
                'comment' => 'Pengajuan penambahan scrap allowance tube 1%.',
                'created_at' => now()->subHours(2),
            ],
        ];

        foreach ($histories as $historyData) {
            BomWorkflowHistory::create($historyData);
        }
    }
}
