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
        $requester = User::where('email', 'requester@bomapp.test')->firstOrFail();
        $ppic2 = User::where('email', 'ppic2@bomapp.test')->firstOrFail();
        $reviewer = User::where('email', 'reviewer@bomapp.test')->firstOrFail();
        $approver = User::where('email', 'approver@bomapp.test')->firstOrFail();

        $snap = fn (string $bom, SapSourceType $type): SapBomSnapshot => SapBomSnapshot::where('bom_number', $bom)
            ->where('source_type', $type)
            ->firstOrFail();

        $bulk1Init = $snap('00000001', SapSourceType::SapInitial);
        $bulk1Upd = $snap('00000001', SapSourceType::SapUpdated);
        $fg1Init = $snap('00000002', SapSourceType::SapInitial);
        $bulk2Init = $snap('00000003', SapSourceType::SapInitial);
        $bulk2Upd = $snap('00000003', SapSourceType::SapUpdated);
        $fg2Init = $snap('00000004', SapSourceType::SapInitial);
        $fg2Ver = $snap('00000004', SapSourceType::SapVerified);

        $proposals = [
            [
                'proposal_code' => 'PROP-2026-0001',
                'base_snapshot_id' => $bulk1Init->id,
                'updated_sap_snapshot_id' => $bulk1Upd->id,
                'target_change_no' => 'ECN-2026-015',
                'bom_no_doc' => '00000001',
                'product_code' => 'BLK-0001',
                'reference_code' => 'REF-RD-2026-01',
                'issued_date' => now()->subDays(3)->toDateString(),
                'batch_size' => 1000.0000,
                'pack_size' => '1000 KG Batch',
                'proposed_base_quantity' => 1000.0000,
                'proposed_base_uom' => 'KG',
                'notes' => 'Penyesuaian komposisi Active Base & penambahan Botanical Fragrance.',
                'status' => ProposalStatus::ReadyForActivation,
                'created_by' => $requester->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now()->subDays(2),
                'approved_by' => $approver->id,
                'approved_at' => now()->subDay(),
            ],
            [
                'proposal_code' => 'PROP-2026-0002',
                'base_snapshot_id' => $fg1Init->id,
                'updated_sap_snapshot_id' => null,
                'target_change_no' => null,
                'bom_no_doc' => '00000002',
                'product_code' => 'FG-0001',
                'reference_code' => 'REF-PKG-2026-02',
                'issued_date' => now()->toDateString(),
                'batch_size' => 1000.0000,
                'pack_size' => '100G Tube',
                'proposed_base_quantity' => 1000.0000,
                'proposed_base_uom' => 'TUB',
                'notes' => 'Penyesuaian overage tube packaging menjadi 1010 EA.',
                'status' => ProposalStatus::SubmittedToReviewer,
                'created_by' => $requester->id,
            ],
            [
                'proposal_code' => 'PROP-2026-0003',
                'base_snapshot_id' => $bulk2Init->id,
                'updated_sap_snapshot_id' => null,
                'target_change_no' => null,
                'bom_no_doc' => '00000003',
                'product_code' => 'BLK-0002',
                'reference_code' => 'REF-RD-2026-03',
                'issued_date' => now()->toDateString(),
                'batch_size' => 500.0000,
                'pack_size' => '500 KG Batch',
                'proposed_base_quantity' => 500.0000,
                'proposed_base_uom' => 'KG',
                'notes' => 'Draft optimasi kadar Ascorbic Acid 99%.',
                'status' => ProposalStatus::Draft,
                'created_by' => $ppic2->id,
            ],
            [
                'proposal_code' => 'PROP-2026-0004',
                'base_snapshot_id' => $fg1Init->id,
                'updated_sap_snapshot_id' => null,
                'target_change_no' => null,
                'bom_no_doc' => '00000002',
                'product_code' => 'FG-0001',
                'reference_code' => 'REF-PKG-2026-04',
                'issued_date' => now()->subDays(4)->toDateString(),
                'batch_size' => 1000.0000,
                'pack_size' => '100G Tube',
                'proposed_base_quantity' => 1000.0000,
                'proposed_base_uom' => 'TUB',
                'notes' => 'Pengajuan penggantian spesifikasi tube.',
                'status' => ProposalStatus::RevisionNeeded,
                'created_by' => $ppic2->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now()->subDays(3),
            ],
            [
                'proposal_code' => 'PROP-2026-0005',
                'base_snapshot_id' => $bulk1Init->id,
                'updated_sap_snapshot_id' => null,
                'target_change_no' => null,
                'bom_no_doc' => '00000001',
                'product_code' => 'BLK-0001',
                'reference_code' => 'REF-RD-2026-05',
                'issued_date' => now()->subDays(2)->toDateString(),
                'batch_size' => 1000.0000,
                'pack_size' => '1000 KG Batch',
                'proposed_base_quantity' => 1000.0000,
                'proposed_base_uom' => 'KG',
                'notes' => 'Penambahan preservative sesuai hasil stability test.',
                'status' => ProposalStatus::SubmittedToApprover,
                'created_by' => $requester->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now()->subDay(),
            ],
            [
                'proposal_code' => 'PROP-2026-0006',
                'base_snapshot_id' => $bulk2Init->id,
                'updated_sap_snapshot_id' => null,
                'target_change_no' => 'ECN-2026-019',
                'bom_no_doc' => '00000003',
                'product_code' => 'BLK-0002',
                'reference_code' => 'REF-RD-2026-06',
                'issued_date' => now()->subDays(5)->toDateString(),
                'batch_size' => 500.0000,
                'pack_size' => '500 KG Batch',
                'proposed_base_quantity' => 500.0000,
                'proposed_base_uom' => 'KG',
                'notes' => 'Disetujui Head of SC, menunggu input ke SAP.',
                'status' => ProposalStatus::Approved,
                'created_by' => $requester->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now()->subDays(4),
                'approved_by' => $approver->id,
                'approved_at' => now()->subDays(3),
            ],
            [
                'proposal_code' => 'PROP-2026-0007',
                'base_snapshot_id' => $bulk1Init->id,
                'updated_sap_snapshot_id' => $bulk1Upd->id,
                'target_change_no' => 'ECN-2026-020',
                'bom_no_doc' => '00000001',
                'product_code' => 'BLK-0001',
                'reference_code' => 'REF-RD-2026-07',
                'issued_date' => now()->subDays(6)->toDateString(),
                'batch_size' => 1000.0000,
                'pack_size' => '1000 KG Batch',
                'proposed_base_quantity' => 1000.0000,
                'proposed_base_uom' => 'KG',
                'notes' => 'Tabel 3 SAP sudah diupload, menunggu verifikasi akhir.',
                'status' => ProposalStatus::SapReconciliationPending,
                'created_by' => $requester->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now()->subDays(5),
                'approved_by' => $approver->id,
                'approved_at' => now()->subDays(4),
            ],
            [
                'proposal_code' => 'PROP-2026-0008',
                'base_snapshot_id' => $bulk2Init->id,
                'updated_sap_snapshot_id' => $bulk2Upd->id,
                'target_change_no' => 'ECN-2026-021',
                'bom_no_doc' => '00000003',
                'product_code' => 'BLK-0002',
                'reference_code' => 'REF-RD-2026-08',
                'issued_date' => now()->subDays(7)->toDateString(),
                'batch_size' => 500.0000,
                'pack_size' => '500 KG Batch',
                'proposed_base_quantity' => 500.0000,
                'proposed_base_uom' => 'KG',
                'notes' => 'Selisih input qty Ascorbic Acid di SAP (85 KG vs usulan 80 KG).',
                'status' => ProposalStatus::SapMismatch,
                'created_by' => $requester->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now()->subDays(6),
                'approved_by' => $approver->id,
                'approved_at' => now()->subDays(5),
            ],
            [
                'proposal_code' => 'PROP-2026-0009',
                'base_snapshot_id' => $fg2Init->id,
                'updated_sap_snapshot_id' => $fg2Ver->id,
                'target_change_no' => 'ECN-2026-025',
                'bom_no_doc' => '00000004',
                'product_code' => 'FG-0002',
                'reference_code' => 'REF-PKG-2026-09',
                'issued_date' => now()->subDays(10)->toDateString(),
                'batch_size' => 2000.0000,
                'pack_size' => '30ML Bottle',
                'proposed_base_quantity' => 2000.0000,
                'proposed_base_uom' => 'BTL',
                'notes' => 'Penghapusan Carton Box lama & penyesuaian scrap Dropper Bottle.',
                'status' => ProposalStatus::Completed,
                'created_by' => $requester->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now()->subDays(9),
                'approved_by' => $approver->id,
                'approved_at' => now()->subDays(8),
            ],
        ];

        foreach ($proposals as $proposalData) {
            BomChangeProposal::updateOrCreate(
                ['proposal_code' => $proposalData['proposal_code']],
                $proposalData
            );
        }

        // Additional proposals PROP-2026-0010 .. PROP-2026-0025 for multi-page pagination & richer queues
        $extraInitialSnapshots = SapBomSnapshot::with('material')
            ->where('source_type', SapSourceType::SapInitial)
            ->whereIn('bom_number', ['00000005', '00000006', '00000007', '00000008', '00000009', '00000010'])
            ->orderBy('bom_number')
            ->get()
            ->values();

        $allStatuses = ProposalStatus::cases();

        for ($num = 10; $num <= 25; $num++) {
            $snapItem = $extraInitialSnapshots[($num - 10) % $extraInitialSnapshots->count()];
            $status = $allStatuses[($num - 10) % count($allStatuses)];
            $isReviewed = in_array($status, [
                ProposalStatus::RevisionNeeded,
                ProposalStatus::SubmittedToApprover,
                ProposalStatus::Approved,
                ProposalStatus::SapReconciliationPending,
                ProposalStatus::SapMismatch,
                ProposalStatus::ReadyForActivation,
                ProposalStatus::Completed,
            ], true);
            $isApproved = in_array($status, [
                ProposalStatus::Approved,
                ProposalStatus::SapReconciliationPending,
                ProposalStatus::SapMismatch,
                ProposalStatus::ReadyForActivation,
                ProposalStatus::Completed,
            ], true);

            $code = 'PROP-2026-'.str_pad((string) $num, 4, '0', STR_PAD_LEFT);

            BomChangeProposal::updateOrCreate(
                ['proposal_code' => $code],
                [
                    'base_snapshot_id' => $snapItem->id,
                    'updated_sap_snapshot_id' => null,
                    'target_change_no' => $isApproved ? 'ECN-2026-'.str_pad((string) ($num + 30), 3, '0', STR_PAD_LEFT) : null,
                    'bom_no_doc' => $snapItem->bom_number,
                    'product_code' => $snapItem->material->material_code,
                    'reference_code' => 'REF-BOM-2026-'.str_pad((string) $num, 2, '0', STR_PAD_LEFT),
                    'issued_date' => now()->subDays(26 - $num)->toDateString(),
                    'batch_size' => $snapItem->base_quantity,
                    'pack_size' => 'Standard Batch',
                    'proposed_base_quantity' => $snapItem->base_quantity,
                    'proposed_base_uom' => $snapItem->base_uom,
                    'notes' => "Usulan penyesuaian formula/packaging untuk {$snapItem->material->material_number} (#{$num}).",
                    'status' => $status,
                    'created_by' => $num % 2 === 0 ? $requester->id : $ppic2->id,
                    'reviewed_by' => $isReviewed ? $reviewer->id : null,
                    'reviewed_at' => $isReviewed ? now()->subDays(25 - $num) : null,
                    'approved_by' => $isApproved ? $approver->id : null,
                    'approved_at' => $isApproved ? now()->subDays(24 - $num) : null,
                ]
            );
        }
    }
}
