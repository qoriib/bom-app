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
        $materials = Material::all()->keyBy('material_code');

        $snapshots = [
            [
                'material_id' => $materials['BLK-0001']->id,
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
                'material_id' => $materials['BLK-0001']->id,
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
                'material_id' => $materials['FG-0001']->id,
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
            [
                'material_id' => $materials['BLK-0002']->id,
                'plant' => '0100',
                'bom_usage' => '1',
                'bom_number' => '00000003',
                'alt_bom' => '1',
                'bom_status' => '1',
                'base_quantity' => 500.0000,
                'base_uom' => 'KG',
                'header_change_no' => 'ECN-2026-003',
                'bom_description' => 'Baseline BoM Bulk Serum Vitamin C',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
                'source_type' => SapSourceType::SapInitial,
                'source_filename' => 'sap_blk_0002_initial.xlsx',
                'uploaded_by' => $admin->id,
            ],
            [
                'material_id' => $materials['BLK-0002']->id,
                'plant' => '0100',
                'bom_usage' => '1',
                'bom_number' => '00000003',
                'alt_bom' => '1',
                'bom_status' => '1',
                'base_quantity' => 500.0000,
                'base_uom' => 'KG',
                'header_change_no' => 'ECN-2026-021',
                'bom_description' => 'Updated BoM Bulk Serum Vitamin C (Mismatch)',
                'valid_from' => '2026-07-01',
                'valid_to' => '2030-12-31',
                'source_type' => SapSourceType::SapUpdated,
                'source_filename' => 'sap_blk_0002_mismatch.xlsx',
                'uploaded_by' => $admin->id,
            ],
            [
                'material_id' => $materials['FG-0002']->id,
                'plant' => '0100',
                'bom_usage' => '1',
                'bom_number' => '00000004',
                'alt_bom' => '1',
                'bom_status' => '1',
                'base_quantity' => 2000.0000,
                'base_uom' => 'BTL',
                'header_change_no' => 'ECN-2026-004',
                'bom_description' => 'Baseline BoM Produk 2 Serum 30ML',
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
                'source_type' => SapSourceType::SapInitial,
                'source_filename' => 'sap_fg_0002_initial.xlsx',
                'uploaded_by' => $admin->id,
            ],
            [
                'material_id' => $materials['FG-0002']->id,
                'plant' => '0100',
                'bom_usage' => '1',
                'bom_number' => '00000004',
                'alt_bom' => '1',
                'bom_status' => '1',
                'base_quantity' => 2000.0000,
                'base_uom' => 'BTL',
                'header_change_no' => 'ECN-2026-025',
                'bom_description' => 'Verified BoM Produk 2 Serum 30ML',
                'valid_from' => '2026-08-01',
                'valid_to' => '2030-12-31',
                'source_type' => SapSourceType::SapVerified,
                'source_filename' => 'sap_fg_0002_verified.xlsx',
                'uploaded_by' => $admin->id,
            ],
        ];

        foreach ($snapshots as $snapshotData) {
            SapBomSnapshot::create($snapshotData);
        }

        // Additional snapshots (00000005 .. 00000016) so pagination > 1 page
        $extraCodes = ['FG-0003', 'FG-0004', 'FG-0005', 'BLK-0003', 'BLK-0004', 'BLK-0005'];
        $seq = 5;
        foreach ($extraCodes as $code) {
            $mat = $materials[$code];
            foreach ([SapSourceType::SapInitial, SapSourceType::SapUpdated] as $idx => $type) {
                $bomNo = str_pad((string) $seq, 8, '0', STR_PAD_LEFT);
                SapBomSnapshot::create([
                    'material_id' => $mat->id,
                    'plant' => '0100',
                    'bom_usage' => '1',
                    'bom_number' => $bomNo,
                    'alt_bom' => '1',
                    'bom_status' => '1',
                    'base_quantity' => 1000.0000,
                    'base_uom' => $mat->base_uom,
                    'header_change_no' => 'ECN-2026-'.str_pad((string) (30 + $seq + $idx), 3, '0', STR_PAD_LEFT),
                    'bom_description' => "{$type->label()} {$mat->material_number}",
                    'valid_from' => '2026-01-01',
                    'valid_to' => '2030-12-31',
                    'source_type' => $type,
                    'source_filename' => strtolower("sap_{$code}_{$type->value}.xlsx"),
                    'uploaded_by' => $admin->id,
                ]);
            }
            $seq++;
        }
    }
}
