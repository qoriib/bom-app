<?php

namespace Database\Seeders;

use App\Enums\MaterialType;
use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $materials = [
            [
                'material_code' => 'FG-0001',
                'material_number' => 'Produk 1 Cream 100G',
                'material_type' => MaterialType::Fg,
                'base_uom' => 'TUB',
            ],
            [
                'material_code' => 'BLK-0001',
                'material_number' => 'Bulk Formula Cream A',
                'material_type' => MaterialType::Bulk,
                'base_uom' => 'KG',
            ],
            [
                'material_code' => 'MAT-0101',
                'material_number' => 'Active Base Emulsion',
                'material_type' => MaterialType::Component,
                'base_uom' => 'KG',
            ],
            [
                'material_code' => 'MAT-0102',
                'material_number' => 'Non-Ionic Emulsifier',
                'material_type' => MaterialType::Component,
                'base_uom' => 'KG',
            ],
            [
                'material_code' => 'MAT-0103',
                'material_number' => 'Preservative Blend',
                'material_type' => MaterialType::Component,
                'base_uom' => 'G',
            ],
            [
                'material_code' => 'MAT-0104',
                'material_number' => 'Botanical Fragrance',
                'material_type' => MaterialType::Component,
                'base_uom' => 'G',
            ],
            [
                'material_code' => 'MAT-0105',
                'material_number' => 'Purified Water USP',
                'material_type' => MaterialType::Component,
                'base_uom' => 'L',
            ],
            [
                'material_code' => 'MAT-0258',
                'material_number' => 'Material 258 Laminated Tube 100G',
                'material_type' => MaterialType::Component,
                'base_uom' => 'EA',
            ],
        ];

        foreach ($materials as $materialData) {
            Material::updateOrCreate(
                ['material_code' => $materialData['material_code']],
                $materialData
            );
        }
    }
}
