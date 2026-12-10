<?php

namespace Database\Seeders;

use App\Enums\ProposalItemChangeOption;
use App\Enums\ProposalItemChangeStatus;
use App\Models\BomChangeProposal;
use App\Models\BomProposalItem;
use App\Models\Material;
use Illuminate\Database\Seeder;

class BomProposalItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $proposal1 = BomChangeProposal::where('proposal_code', 'PROP-2026-0001')
            ->with('baseSnapshot.items')
            ->firstOrFail();

        $baseItems1 = $proposal1->baseSnapshot->items->keyBy('item_no');
        $fragrance = Material::where('material_code', 'MAT-0104')->firstOrFail();

        $proposal1Items = [
            [
                'bom_change_proposal_id' => $proposal1->id,
                'original_snapshot_item_id' => $baseItems1['0010']->id,
                'item_no' => '0010',
                'item_id_code' => 'A11',
                'component_id' => $baseItems1['0010']->component_id,
                'bom_component_name' => $baseItems1['0010']->bom_component_name,
                'item_category' => 'L',
                'quantity' => 260.0000,
                'uom' => 'KG',
                'item_change_no' => 'ECN-2026-015',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'change_status' => ProposalItemChangeStatus::Change,
                'change_option' => ProposalItemChangeOption::ChangeQty,
                'item_remark' => 'Naik dari 250 KG menjadi 260 KG',
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'original_snapshot_item_id' => $baseItems1['0020']->id,
                'item_no' => '0020',
                'item_id_code' => 'A12',
                'component_id' => $baseItems1['0020']->component_id,
                'bom_component_name' => $baseItems1['0020']->bom_component_name,
                'item_category' => 'L',
                'quantity' => 50.0000,
                'uom' => 'KG',
                'item_change_no' => 'ECN-2026-001',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'change_status' => ProposalItemChangeStatus::NoChange,
                'change_option' => ProposalItemChangeOption::None,
                'item_remark' => null,
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'original_snapshot_item_id' => $baseItems1['0030']->id,
                'item_no' => '0030',
                'item_id_code' => 'A13',
                'component_id' => $baseItems1['0030']->component_id,
                'bom_component_name' => $baseItems1['0030']->bom_component_name,
                'item_category' => 'L',
                'quantity' => 500.0000,
                'uom' => 'G',
                'item_change_no' => 'ECN-2026-001',
                'storage_location' => 'SL02',
                'usage_probability' => 100.00,
                'change_status' => ProposalItemChangeStatus::NoChange,
                'change_option' => ProposalItemChangeOption::None,
                'item_remark' => null,
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'original_snapshot_item_id' => $baseItems1['0040']->id,
                'item_no' => '0040',
                'item_id_code' => 'A14',
                'component_id' => $baseItems1['0040']->component_id,
                'bom_component_name' => $baseItems1['0040']->bom_component_name,
                'item_category' => 'L',
                'quantity' => 689.4000,
                'uom' => 'L',
                'item_change_no' => 'ECN-2026-015',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'change_status' => ProposalItemChangeStatus::Change,
                'change_option' => ProposalItemChangeOption::ChangeQty,
                'item_remark' => 'Penyesuaian balance air',
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'original_snapshot_item_id' => null,
                'item_no' => '0050',
                'item_id_code' => 'A15',
                'component_id' => $fragrance->id,
                'bom_component_name' => $fragrance->material_number,
                'item_category' => 'L',
                'quantity' => 100.0000,
                'uom' => 'G',
                'item_change_no' => 'ECN-2026-015',
                'storage_location' => 'SL02',
                'usage_probability' => 100.00,
                'change_status' => ProposalItemChangeStatus::Change,
                'change_option' => ProposalItemChangeOption::Add,
                'item_remark' => 'Penambahan komponen fragrance baru',
            ],
        ];

        foreach ($proposal1Items as $itemData) {
            BomProposalItem::create($itemData);
        }

        $proposal2 = BomChangeProposal::where('proposal_code', 'PROP-2026-0002')
            ->with('baseSnapshot.items')
            ->firstOrFail();

        $baseItems2 = $proposal2->baseSnapshot->items->keyBy('item_no');

        $proposal2Items = [
            [
                'bom_change_proposal_id' => $proposal2->id,
                'original_snapshot_item_id' => $baseItems2['0010']->id,
                'item_no' => '0010',
                'item_id_code' => 'B01',
                'component_id' => $baseItems2['0010']->component_id,
                'bom_component_name' => $baseItems2['0010']->bom_component_name,
                'item_category' => 'L',
                'quantity' => 100.0000,
                'uom' => 'KG',
                'item_change_no' => 'ECN-2026-002',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'change_status' => ProposalItemChangeStatus::NoChange,
                'change_option' => ProposalItemChangeOption::None,
                'item_remark' => null,
            ],
            [
                'bom_change_proposal_id' => $proposal2->id,
                'original_snapshot_item_id' => $baseItems2['0020']->id,
                'item_no' => '0020',
                'item_id_code' => 'P01',
                'component_id' => $baseItems2['0020']->component_id,
                'bom_component_name' => $baseItems2['0020']->bom_component_name,
                'item_category' => 'L',
                'quantity' => 1010.0000,
                'uom' => 'EA',
                'item_change_no' => null,
                'storage_location' => 'SL03',
                'usage_probability' => 100.00,
                'change_status' => ProposalItemChangeStatus::Change,
                'change_option' => ProposalItemChangeOption::ChangeQty,
                'item_remark' => 'Tambah 1% scrap allowance untuk tube',
            ],
        ];

        foreach ($proposal2Items as $itemData) {
            BomProposalItem::create($itemData);
        }
    }
}
