<?php

namespace Database\Seeders;

use App\Enums\ProposalStatus;
use App\Enums\SapSourceType;
use App\Models\BomChangeProposal;
use App\Models\SapBomSnapshot;
use App\Models\User;
use Illuminate\Database\Seeder;

class BomChangeProposalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@bomapp.test')->firstOrFail();
        $reviewer = User::where('email', 'reviewer@bomapp.test')->firstOrFail();
        $approver = User::where('email', 'approver@bomapp.test')->firstOrFail();

        $bulkInitial = SapBomSnapshot::where('bom_number', '00000001')
            ->where('source_type', SapSourceType::SapInitial)
            ->firstOrFail();

        $bulkUpdated = SapBomSnapshot::where('bom_number', '00000001')
            ->where('source_type', SapSourceType::SapUpdated)
            ->firstOrFail();

        $fgInitial = SapBomSnapshot::where('bom_number', '00000002')
            ->where('source_type', SapSourceType::SapInitial)
            ->firstOrFail();

        BomChangeProposal::updateOrCreate(
            ['proposal_code' => 'PROP-2026-0001'],
            [
                'base_snapshot_id' => $bulkInitial->id,
                'updated_sap_snapshot_id' => $bulkUpdated->id,
                'target_change_no' => 'ECN-2026-015',
                'reference_code' => 'REF-RD-2026-01',
                'pack_size' => '1000 KG Batch',
                'proposed_base_quantity' => 1000.0000,
                'proposed_base_uom' => 'KG',
                'notes' => 'Penyesuaian komposisi Active Base & penambahan Botanical Fragrance.',
                'status' => ProposalStatus::ReadyForActivation,
                'created_by' => $admin->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now()->subDays(2),
                'approved_by' => $approver->id,
                'approved_at' => now()->subDay(),
            ]
        );

        BomChangeProposal::updateOrCreate(
            ['proposal_code' => 'PROP-2026-0002'],
            [
                'base_snapshot_id' => $fgInitial->id,
                'updated_sap_snapshot_id' => null,
                'target_change_no' => null,
                'reference_code' => 'REF-PKG-2026-02',
                'pack_size' => '100G Tube',
                'proposed_base_quantity' => 1000.0000,
                'proposed_base_uom' => 'TUB',
                'notes' => 'Penyesuaian overage tube packaging menjadi 1010 EA.',
                'status' => ProposalStatus::SubmittedToReviewer,
                'created_by' => $admin->id,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'approved_by' => null,
                'approved_at' => null,
            ]
        );
    }
}
