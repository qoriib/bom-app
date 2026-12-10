<?php

namespace Database\Seeders;

use App\Enums\ProposalItemChangeOption;
use App\Enums\ProposalItemChangeStatus;
use App\Models\BomChangeProposal;
use App\Models\BomProposalItem;
use App\Models\Material;
use App\Models\SapBomSnapshotItem;
use Illuminate\Database\Seeder;

class BomProposalItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $materials = Material::all()->keyBy('material_code');

        $makeFromOrig = function (
            BomChangeProposal $proposal,
            SapBomSnapshotItem $orig,
            float $qty,
            ProposalItemChangeOption $option = ProposalItemChangeOption::None,
            ?string $remark = null
        ): array {
            $isChanged = $option !== ProposalItemChangeOption::None || abs((float) $orig->quantity - $qty) > 0.0001;
            $compCode = $orig->component->material_code;

            return [
                'bom_change_proposal_id' => $proposal->id,
                'original_snapshot_item_id' => $orig->id,
                'item_no' => $orig->item_no,
                'item_id_code' => $orig->item_id_code,
                'component_id' => $orig->component_id,
                'bom_component_name' => $orig->bom_component_name,
                'item_category' => $orig->item_category,
                'quantity' => $qty,
                'uom' => $orig->uom,
                'item_change_no' => $isChanged ? ($proposal->target_change_no ?? $orig->item_change_no) : $orig->item_change_no,
                'storage_location' => $orig->storage_location,
                'strategy' => $orig->strategy,
                'priority' => $orig->priority,
                'usage_probability' => $orig->usage_probability,
                'combine_key' => "{$proposal->product_code}|{$orig->item_no}|{$compCode}|".number_format($qty, 4, '.', '')."|{$orig->uom}",
                'change_status' => $isChanged ? ProposalItemChangeStatus::Change : ProposalItemChangeStatus::NoChange,
                'auto_remark' => $isChanged ? 'Change' : 'No Change',
                'change_option' => $option,
                'option_code' => $option->optionCode(),
                'item_remark' => $remark,
                'is_deleted_component' => in_array($option, [ProposalItemChangeOption::Delete, ProposalItemChangeOption::Discontinue], true),
            ];
        };

        $proposals = BomChangeProposal::with('baseSnapshot.items.component')->get()->keyBy('proposal_code');

        $rows = [];

        // 1. PROP-2026-0001 (READY_FOR_ACTIVATION)
        $p1 = $proposals['PROP-2026-0001'];
        $b1 = $p1->baseSnapshot->items->keyBy('item_no');
        $frag = $materials['MAT-0104'];
        $rows[] = $makeFromOrig($p1, $b1['0010'], 260.0, ProposalItemChangeOption::ChangeQty, 'Naik dari 250 KG menjadi 260 KG');
        $rows[] = $makeFromOrig($p1, $b1['0020'], 50.0);
        $rows[] = $makeFromOrig($p1, $b1['0030'], 500.0);
        $rows[] = $makeFromOrig($p1, $b1['0040'], 689.4, ProposalItemChangeOption::ChangeQty, 'Penyesuaian balance air');
        $rows[] = [
            'bom_change_proposal_id' => $p1->id,
            'original_snapshot_item_id' => null,
            'item_no' => '0050',
            'item_id_code' => 'A15',
            'component_id' => $frag->id,
            'bom_component_name' => $frag->material_number,
            'item_category' => 'L',
            'quantity' => 100.0,
            'uom' => 'G',
            'item_change_no' => $p1->target_change_no,
            'storage_location' => 'SL02',
            'strategy' => '2',
            'priority' => '1',
            'usage_probability' => 100.00,
            'combine_key' => "BLK-0001|0050|{$frag->material_code}|100.0000|G",
            'change_status' => ProposalItemChangeStatus::Change,
            'auto_remark' => 'Change',
            'change_option' => ProposalItemChangeOption::Add,
            'option_code' => 'A',
            'item_remark' => 'Penambahan komponen fragrance baru',
            'is_deleted_component' => false,
        ];

        // 2. PROP-2026-0002 (SUBMITTED_TO_REVIEWER)
        $p2 = $proposals['PROP-2026-0002'];
        $b2 = $p2->baseSnapshot->items->keyBy('item_no');
        $rows[] = $makeFromOrig($p2, $b2['0010'], 100.0);
        $rows[] = $makeFromOrig($p2, $b2['0020'], 1010.0, ProposalItemChangeOption::ChangeQty, 'Tambah 1% scrap allowance untuk tube');

        // 3. PROP-2026-0003 (DRAFT)
        $p3 = $proposals['PROP-2026-0003'];
        $b3 = $p3->baseSnapshot->items->keyBy('item_no');
        $rows[] = $makeFromOrig($p3, $b3['0010'], 80.0, ProposalItemChangeOption::ChangeQty, 'Optimasi kadar Ascorbic Acid');
        $rows[] = $makeFromOrig($p3, $b3['0020'], 125.0);
        $rows[] = $makeFromOrig($p3, $b3['0030'], 295.0, ProposalItemChangeOption::ChangeQty, 'Balance pelarut');

        // 4. PROP-2026-0004 (REVISION_NEEDED)
        $p4 = $proposals['PROP-2026-0004'];
        $b4 = $p4->baseSnapshot->items->keyBy('item_no');
        $rows[] = $makeFromOrig($p4, $b4['0010'], 100.0);
        $rows[] = $makeFromOrig($p4, $b4['0020'], 1000.0, ProposalItemChangeOption::Reactive, 'Reaktif spesifikasi tube lama');

        // 5. PROP-2026-0005 (SUBMITTED_TO_APPROVER)
        $p5 = $proposals['PROP-2026-0005'];
        $b5 = $p5->baseSnapshot->items->keyBy('item_no');
        $rows[] = $makeFromOrig($p5, $b5['0010'], 250.0);
        $rows[] = $makeFromOrig($p5, $b5['0030'], 550.0, ProposalItemChangeOption::ChangeQty, 'Kenaikan preservative 10%');

        // 6. PROP-2026-0006 (APPROVED)
        $p6 = $proposals['PROP-2026-0006'];
        $b6 = $p6->baseSnapshot->items->keyBy('item_no');
        $rows[] = $makeFromOrig($p6, $b6['0010'], 82.0, ProposalItemChangeOption::ChangeQty, 'Disetujui naik ke 82 KG');
        $rows[] = $makeFromOrig($p6, $b6['0020'], 125.0);

        // 7. PROP-2026-0007 (SAP_RECONCILIATION_PENDING)
        $p7 = $proposals['PROP-2026-0007'];
        $b7 = $p7->baseSnapshot->items->keyBy('item_no');
        $rows[] = $makeFromOrig($p7, $b7['0010'], 260.0, ProposalItemChangeOption::ChangeQty, 'Update qty di SAP');
        $rows[] = $makeFromOrig($p7, $b7['0020'], 50.0);

        // 8. PROP-2026-0008 (SAP_MISMATCH)
        $p8 = $proposals['PROP-2026-0008'];
        $b8 = $p8->baseSnapshot->items->keyBy('item_no');
        $rows[] = $makeFromOrig($p8, $b8['0010'], 80.0, ProposalItemChangeOption::ChangeQty, 'Usulan 80 KG (di SAP terinput 85 KG)');
        $rows[] = $makeFromOrig($p8, $b8['0020'], 120.0, ProposalItemChangeOption::ChangeQty, 'Penyesuaian gel');
        $rows[] = $makeFromOrig($p8, $b8['0030'], 300.0);

        // 9. PROP-2026-0009 (COMPLETED — includes DELETE & DISCONTINUE for Old deleted component)
        $p9 = $proposals['PROP-2026-0009'];
        $b9 = $p9->baseSnapshot->items->keyBy('item_no');
        $rows[] = $makeFromOrig($p9, $b9['0010'], 60.0);
        $rows[] = $makeFromOrig($p9, $b9['0020'], 2020.0, ProposalItemChangeOption::ChangeQty, 'Tambah 1% scrap dropper bottle');
        $rows[] = $makeFromOrig($p9, $b9['0030'], 2000.0, ProposalItemChangeOption::Delete, 'Hapus carton box dari BoM utama');

        foreach ($rows as $row) {
            BomProposalItem::create($row);
        }

        // Items for PROP-2026-0010 .. PROP-2026-0025
        $optionCycle = [
            ProposalItemChangeOption::ChangeQty,
            ProposalItemChangeOption::Add,
            ProposalItemChangeOption::Delete,
            ProposalItemChangeOption::Discontinue,
            ProposalItemChangeOption::Reactive,
        ];

        for ($num = 10; $num <= 25; $num++) {
            $code = 'PROP-2026-'.str_pad((string) $num, 4, '0', STR_PAD_LEFT);
            $prop = $proposals[$code];
            $baseItems = $prop->baseSnapshot->items->values();

            foreach ($baseItems as $idx => $origItem) {
                if ($idx === 0) {
                    $opt = $optionCycle[($num - 10) % count($optionCycle)];
                    $newQty = $opt === ProposalItemChangeOption::ChangeQty ? (float) $origItem->quantity + 10.0 : (float) $origItem->quantity;
                    BomProposalItem::create($makeFromOrig($prop, $origItem, $newQty, $opt, "Penyesuaian {$opt->label()} pada {$code}"));
                } else {
                    BomProposalItem::create($makeFromOrig($prop, $origItem, (float) $origItem->quantity));
                }
            }
        }
    }
}
