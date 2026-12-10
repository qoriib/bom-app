<?php

namespace Database\Seeders;

use App\Enums\SapSourceType;
use App\Models\Material;
use App\Models\SapBomSnapshot;
use App\Models\User;
use Illuminate\Database\Seeder;

class SapBomSnapshotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@bomapp.test')->firstOrFail();
        $bulkMaterial = Material::where('material_code', 'BLK-0001')->firstOrFail();
        $fgMaterial = Material::where('material_code', 'FG-0001')->firstOrFail();

        $snapshots = [
            [
                'material_id' => $bulkMaterial->id,
                'plant' => '0100',
                'bom_usage' => '1',
                'bom_number' => '00000001',
                'alt_bom' => '1',
                'bom_status' => '1',
                'base_quantity' => 1000.0000,
                'base_uom' => 'KG',
                'header_change_no' => 'ECN-2026-001',
                'bom_description' => 'Baseline BoM Bulk Formula Cream A',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
                'source_type' => SapSourceType::SapInitial,
                'source_filename' => 'sap_blk_0001_initial.xlsx',
                'uploaded_by' => $admin->id,
            ],
            [
                'material_id' => $bulkMaterial->id,
                'plant' => '0100',
                'bom_usage' => '1',
                'bom_number' => '00000001',
                'alt_bom' => '1',
                'bom_status' => '1',
                'base_quantity' => 1000.0000,
                'base_uom' => 'KG',
                'header_change_no' => 'ECN-2026-015',
                'bom_description' => 'Updated BoM Bulk Formula Cream A',
                'valid_from' => '2026-06-01',
                'valid_to' => '2030-12-31',
                'source_type' => SapSourceType::SapUpdated,
                'source_filename' => 'sap_blk_0001_updated.xlsx',
                'uploaded_by' => $admin->id,
            ],
            [
                'material_id' => $fgMaterial->id,
                'plant' => '0100',
                'bom_usage' => '1',
                'bom_number' => '00000002',
                'alt_bom' => '1',
                'bom_status' => '1',
                'base_quantity' => 1000.0000,
                'base_uom' => 'TUB',
                'header_change_no' => 'ECN-2026-002',
                'bom_description' => 'Baseline BoM Produk 1 Cream 100G',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
                'source_type' => SapSourceType::SapInitial,
                'source_filename' => 'sap_fg_0001_initial.xlsx',
                'uploaded_by' => $admin->id,
            ],
        ];

        foreach ($snapshots as $snapshotData) {
            SapBomSnapshot::create($snapshotData);
        }
    }
}
