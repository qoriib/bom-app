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

        $snap = fn (string $bom, SapSourceType $type): SapBomSnapshot => SapBomSnapshot::where('bom_number', $bom)
            ->where('source_type', $type)
            ->firstOrFail();

        $makeItem = function (
            SapBomSnapshot $snapshot,
            string $headerCode,
            string $itemNo,
            string $itemId,
            string $compCode,
            float $qty,
            string $uom,
            string $ict = 'L',
            ?string $changeNo = null,
            string $stLoc = 'SL01'
        ) use ($materials): array {
            $mat = $materials[$compCode];

            return [
                'sap_bom_snapshot_id' => $snapshot->id,
                'item_no' => $itemNo,
                'item_id_code' => $itemId,
                'component_id' => $mat->id,
                'bom_component_name' => $mat->material_number,
                'item_category' => $ict,
                'bom_category' => 'M',
                'quantity' => $qty,
                'uom' => $uom,
                'item_change_no' => $changeNo ?? $snapshot->header_change_no,
                'storage_location' => $stLoc,
                'strategy' => '2',
                'priority' => '1',
                'usage_probability' => 100.00,
                'costing' => 'X',
                'sap_flag' => '1',
                'combine_key' => "{$headerCode}|{$itemNo}|{$compCode}|".number_format($qty, 4, '.', '')."|{$uom}",
                'valid_from' => '2026-01-01',
                'valid_to' => '2030-12-31',
            ];
        };

        $bulk1Init = $snap('00000001', SapSourceType::SapInitial);
        $bulk1Upd = $snap('00000001', SapSourceType::SapUpdated);
        $fg1Init = $snap('00000002', SapSourceType::SapInitial);
        $bulk2Init = $snap('00000003', SapSourceType::SapInitial);
        $bulk2Upd = $snap('00000003', SapSourceType::SapUpdated);
        $fg2Init = $snap('00000004', SapSourceType::SapInitial);
        $fg2Ver = $snap('00000004', SapSourceType::SapVerified);

        $items = [
            // 00000001 Initial
            $makeItem($bulk1Init, 'BLK-0001', '0010', 'A11', 'MAT-0101', 250.0, 'KG'),
            $makeItem($bulk1Init, 'BLK-0001', '0020', 'A12', 'MAT-0102', 50.0, 'KG'),
            $makeItem($bulk1Init, 'BLK-0001', '0030', 'A13', 'MAT-0103', 500.0, 'G', 'L', null, 'SL02'),
            $makeItem($bulk1Init, 'BLK-0001', '0040', 'A14', 'MAT-0105', 699.5, 'L'),

            // 00000001 Updated
            $makeItem($bulk1Upd, 'BLK-0001', '0010', 'A11', 'MAT-0101', 260.0, 'KG'),
            $makeItem($bulk1Upd, 'BLK-0001', '0020', 'A12', 'MAT-0102', 50.0, 'KG', 'L', 'ECN-2026-001'),
            $makeItem($bulk1Upd, 'BLK-0001', '0030', 'A13', 'MAT-0103', 500.0, 'G', 'L', 'ECN-2026-001', 'SL02'),
            $makeItem($bulk1Upd, 'BLK-0001', '0040', 'A14', 'MAT-0105', 689.4, 'L'),
            $makeItem($bulk1Upd, 'BLK-0001', '0050', 'A15', 'MAT-0104', 100.0, 'G', 'L', null, 'SL02'),

            // 00000002 FG-0001 Initial
            $makeItem($fg1Init, 'FG-0001', '0010', 'B01', 'BLK-0001', 100.0, 'KG'),
            $makeItem($fg1Init, 'FG-0001', '0020', 'P01', 'MAT-0258', 1000.0, 'EA', 'L', null, 'SL03'),

            // 00000003 BLK-0002 Initial
            $makeItem($bulk2Init, 'BLK-0002', '0010', 'C01', 'MAT-0106', 75.0, 'KG'),
            $makeItem($bulk2Init, 'BLK-0002', '0020', 'C02', 'MAT-0107', 125.0, 'KG'),
            $makeItem($bulk2Init, 'BLK-0002', '0030', 'C03', 'MAT-0105', 300.0, 'L'),

            // 00000003 BLK-0002 Updated (Mismatch: qty 85 instead of 80)
            $makeItem($bulk2Upd, 'BLK-0002', '0010', 'C01', 'MAT-0106', 85.0, 'KG'),
            $makeItem($bulk2Upd, 'BLK-0002', '0020', 'C02', 'MAT-0107', 120.0, 'KG'),
            $makeItem($bulk2Upd, 'BLK-0002', '0030', 'C03', 'MAT-0105', 300.0, 'L'),

            // 00000004 FG-0002 Initial
            $makeItem($fg2Init, 'FG-0002', '0010', 'D01', 'BLK-0002', 60.0, 'KG'),
            $makeItem($fg2Init, 'FG-0002', '0020', 'D02', 'MAT-0259', 2000.0, 'EA', 'L', null, 'SL03'),
            $makeItem($fg2Init, 'FG-0002', '0030', 'D03', 'MAT-0260', 2000.0, 'EA', 'N', null, 'SL03'),

            // 00000004 FG-0002 Verified (0030 deleted, 0040 added)
            $makeItem($fg2Ver, 'FG-0002', '0010', 'D01', 'BLK-0002', 60.0, 'KG'),
            $makeItem($fg2Ver, 'FG-0002', '0020', 'D02', 'MAT-0259', 2020.0, 'EA', 'L', null, 'SL03'),
        ];

        foreach ($items as $itemData) {
            SapBomSnapshotItem::create($itemData);
        }

        // Populate items for extra snapshots 00000005 .. 00000010
        $extraSnapshots = SapBomSnapshot::with('material')
            ->whereIn('bom_number', ['00000005', '00000006', '00000007', '00000008', '00000009', '00000010'])
            ->get();

        $compPool = ['MAT-0301', 'MAT-0302', 'MAT-0303', 'MAT-0304', 'MAT-0305', 'MAT-0306', 'MAT-0307'];
        foreach ($extraSnapshots as $idx => $extraSnap) {
            $headerCode = $extraSnap->material->material_code;
            $c1 = $compPool[$idx % count($compPool)];
            $c2 = $compPool[($idx + 1) % count($compPool)];
            $c3 = $compPool[($idx + 2) % count($compPool)];

            SapBomSnapshotItem::create($makeItem($extraSnap, $headerCode, '0010', 'E01', $c1, 120.0, $materials[$c1]->base_uom));
            SapBomSnapshotItem::create($makeItem($extraSnap, $headerCode, '0020', 'E02', $c2, 85.5, $materials[$c2]->base_uom));
            SapBomSnapshotItem::create($makeItem($extraSnap, $headerCode, '0030', 'E03', $c3, 45.0, $materials[$c3]->base_uom, 'N', null, 'SL02'));
        }
    }
}
