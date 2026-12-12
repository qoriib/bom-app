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
        $requester = User::where('email', 'requester@bomapp.test')->firstOrFail();
        $admin = User::where('email', 'admin@bomapp.test')->firstOrFail();
        $ppic2 = User::where('email', 'ppic2@bomapp.test')->firstOrFail();
        $reviewer = User::where('email', 'reviewer@bomapp.test')->firstOrFail();
        $approver = User::where('email', 'approver@bomapp.test')->firstOrFail();

        $proposals = BomChangeProposal::all()->keyBy('proposal_code');

        $histories = [
            // PROP-2026-0001
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0001']->id,
                'actor_id' => $requester->id,
                'actor_role' => UserRole::Requester,
                'action' => WorkflowAction::Submit,
                'comment' => 'Pengajuan perubahan komposisi Bulk Formula Cream A.',
                'created_at' => now()->subDays(3),
            ],
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0001']->id,
                'actor_id' => $reviewer->id,
                'actor_role' => UserRole::Reviewer,
                'action' => WorkflowAction::ReviewApprove,
                'comment' => 'Perhitungan balance formula sudah sesuai.',
                'created_at' => now()->subDays(2),
            ],
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0001']->id,
                'actor_id' => $approver->id,
                'actor_role' => UserRole::Approver,
                'action' => WorkflowAction::Approve,
                'comment' => 'Disetujui untuk diupdate ke SAP.',
                'created_at' => now()->subDay(),
            ],
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0001']->id,
                'actor_id' => $admin->id,
                'actor_role' => UserRole::Administrator,
                'action' => WorkflowAction::UploadSapResult,
                'comment' => 'Upload hasil download SAP terbaru (ECN-2026-015).',
                'created_at' => now()->subHours(7),
            ],
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0001']->id,
                'actor_id' => $admin->id,
                'actor_role' => UserRole::Administrator,
                'action' => WorkflowAction::MarkMatched,
                'comment' => 'Seluruh item SAP aktual sesuai dengan proposal.',
                'created_at' => now()->subHours(6),
            ],
            // PROP-2026-0002
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0002']->id,
                'actor_id' => $requester->id,
                'actor_role' => UserRole::Requester,
                'action' => WorkflowAction::Submit,
                'comment' => 'Pengajuan penambahan scrap allowance tube 1%.',
                'created_at' => now()->subHours(2),
            ],
            // PROP-2026-0004 (Rejected)
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0004']->id,
                'actor_id' => $ppic2->id,
                'actor_role' => UserRole::Requester,
                'action' => WorkflowAction::Submit,
                'comment' => 'Pengajuan reaktif spesifikasi tube.',
                'created_at' => now()->subDays(4),
            ],
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0004']->id,
                'actor_id' => $reviewer->id,
                'actor_role' => UserRole::Reviewer,
                'action' => WorkflowAction::ReviewReject,
                'comment' => 'Mohon lampirkan nomor referensi SFF dari tim Packaging.',
                'created_at' => now()->subDays(3),
            ],
            // PROP-2026-0008 (Mismatch)
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0008']->id,
                'actor_id' => $admin->id,
                'actor_role' => UserRole::Administrator,
                'action' => WorkflowAction::MarkMismatch,
                'comment' => 'Qty Ascorbic Acid di SAP terinput 85 KG, seharusnya 80 KG.',
                'created_at' => now()->subHours(4),
            ],
            // PROP-2026-0009 (Completed)
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0009']->id,
                'actor_id' => $admin->id,
                'actor_role' => UserRole::Administrator,
                'action' => WorkflowAction::SendToActivation,
                'comment' => 'Task dikirim ke tim Activation. Proses BoM selesai.',
                'created_at' => now()->subDays(7),
            ],
        ];

        foreach ($histories as $historyData) {
            BomWorkflowHistory::create($historyData);
        }

        // Additional workflow histories for PROP-2026-0010 .. PROP-2026-0025
        for ($num = 10; $num <= 25; $num++) {
            $code = 'PROP-2026-'.str_pad((string) $num, 4, '0', STR_PAD_LEFT);
            $prop = $proposals[$code];

            BomWorkflowHistory::create([
                'bom_change_proposal_id' => $prop->id,
                'actor_id' => $prop->created_by,
                'actor_role' => UserRole::Requester,
                'action' => WorkflowAction::Submit,
                'comment' => "Pengajuan {$code} dibuat oleh PPIC.",
                'created_at' => now()->subDays(26 - $num),
            ]);

            if ($prop->reviewed_by) {
                BomWorkflowHistory::create([
                    'bom_change_proposal_id' => $prop->id,
                    'actor_id' => $reviewer->id,
                    'actor_role' => UserRole::Reviewer,
                    'action' => WorkflowAction::ReviewApprove,
                    'comment' => "Review selesai untuk {$code}.",
                    'created_at' => now()->subDays(25 - $num),
                ]);
            }

            if ($prop->approved_by) {
                BomWorkflowHistory::create([
                    'bom_change_proposal_id' => $prop->id,
                    'actor_id' => $approver->id,
                    'actor_role' => UserRole::Approver,
                    'action' => WorkflowAction::Approve,
                    'comment' => "Disetujui Head of SC untuk {$code}.",
                    'created_at' => now()->subDays(24 - $num),
                ]);
            }
        }
    }
}
