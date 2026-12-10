<?php

namespace Database\Seeders;

use App\Enums\SapSourceType;
use App\Models\Material;
use App\Models\SapBomSnapshot;
use App\Models\SapBomSnapshotItem;
use Illuminate\Database\Seeder;

class SapBomSnapshotItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $materials = Material::all()->keyBy('material_code');

        $bulkInitial = SapBomSnapshot::where('bom_number', '00000001')
            ->where('source_type', SapSourceType::SapInitial)
            ->firstOrFail();

        $bulkUpdated = SapBomSnapshot::where('bom_number', '00000001')
            ->where('source_type', SapSourceType::SapUpdated)
            ->firstOrFail();

        $fgInitial = SapBomSnapshot::where('bom_number', '00000002')
            ->where('source_type', SapSourceType::SapInitial)
            ->firstOrFail();

        $items = [
            // Bulk Initial Snapshot Items
            [
                'sap_bom_snapshot_id' => $bulkInitial->id,
                'item_no' => '0010',
                'item_id_code' => 'A11',
                'component_id' => $materials['MAT-0101']->id,
                'bom_component_name' => $materials['MAT-0101']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 250.0000,
                'uom' => 'KG',
                'item_change_no' => 'ECN-2026-001',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
            ],
            [
                'sap_bom_snapshot_id' => $bulkInitial->id,
                'item_no' => '0020',
                'item_id_code' => 'A12',
                'component_id' => $materials['MAT-0102']->id,
                'bom_component_name' => $materials['MAT-0102']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 50.0000,
                'uom' => 'KG',
                'item_change_no' => 'ECN-2026-001',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
            ],
            [
                'sap_bom_snapshot_id' => $bulkInitial->id,
                'item_no' => '0030',
                'item_id_code' => 'A13',
                'component_id' => $materials['MAT-0103']->id,
                'bom_component_name' => $materials['MAT-0103']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 500.0000,
                'uom' => 'G',
                'item_change_no' => 'ECN-2026-001',
                'storage_location' => 'SL02',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
            ],
            [
                'sap_bom_snapshot_id' => $bulkInitial->id,
                'item_no' => '0040',
                'item_id_code' => 'A14',
                'component_id' => $materials['MAT-0105']->id,
                'bom_component_name' => $materials['MAT-0105']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 699.5000,
                'uom' => 'L',
                'item_change_no' => 'ECN-2026-001',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
            ],

            // Bulk Updated Snapshot Items (Post-SAP Update)
            [
                'sap_bom_snapshot_id' => $bulkUpdated->id,
                'item_no' => '0010',
                'item_id_code' => 'A11',
                'component_id' => $materials['MAT-0101']->id,
                'bom_component_name' => $materials['MAT-0101']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 260.0000,
                'uom' => 'KG',
                'item_change_no' => 'ECN-2026-015',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-06-01',
                'valid_to' => '2030-12-31',
            ],
            [
                'sap_bom_snapshot_id' => $bulkUpdated->id,
                'item_no' => '0020',
                'item_id_code' => 'A12',
                'component_id' => $materials['MAT-0102']->id,
                'bom_component_name' => $materials['MAT-0102']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 50.0000,
                'uom' => 'KG',
                'item_change_no' => 'ECN-2026-001',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
            ],
            [
                'sap_bom_snapshot_id' => $bulkUpdated->id,
                'item_no' => '0030',
                'item_id_code' => 'A13',
                'component_id' => $materials['MAT-0103']->id,
                'bom_component_name' => $materials['MAT-0103']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 500.0000,
                'uom' => 'G',
                'item_change_no' => 'ECN-2026-001',
                'storage_location' => 'SL02',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
            ],
            [
                'sap_bom_snapshot_id' => $bulkUpdated->id,
                'item_no' => '0040',
                'item_id_code' => 'A14',
                'component_id' => $materials['MAT-0105']->id,
                'bom_component_name' => $materials['MAT-0105']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 689.4000,
                'uom' => 'L',
                'item_change_no' => 'ECN-2026-015',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-06-01',
                'valid_to' => '2030-12-31',
            ],
            [
                'sap_bom_snapshot_id' => $bulkUpdated->id,
                'item_no' => '0050',
                'item_id_code' => 'A15',
                'component_id' => $materials['MAT-0104']->id,
                'bom_component_name' => $materials['MAT-0104']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 100.0000,
                'uom' => 'G',
                'item_change_no' => 'ECN-2026-015',
                'storage_location' => 'SL02',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-06-01',
                'valid_to' => '2030-12-31',
            ],

            // FG Initial Snapshot Items
            [
                'sap_bom_snapshot_id' => $fgInitial->id,
                'item_no' => '0010',
                'item_id_code' => 'B01',
                'component_id' => $materials['BLK-0001']->id,
                'bom_component_name' => $materials['BLK-0001']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 100.0000,
                'uom' => 'KG',
                'item_change_no' => 'ECN-2026-002',
                'storage_location' => 'SL01',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
            ],
            [
                'sap_bom_snapshot_id' => $fgInitial->id,
                'item_no' => '0020',
                'item_id_code' => 'P01',
                'component_id' => $materials['MAT-0258']->id,
                'bom_component_name' => $materials['MAT-0258']->material_number,
                'item_category' => 'L',
                'bom_category' => 'M',
                'quantity' => 1000.0000,
                'uom' => 'EA',
                'item_change_no' => 'ECN-2026-002',
                'storage_location' => 'SL03',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
            ],
        ];

        foreach ($items as $itemData) {
            SapBomSnapshotItem::create($itemData);
        }
    }
}
