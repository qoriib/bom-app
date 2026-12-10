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
            ['material_code' => 'FG-0001', 'material_number' => 'Produk 1 Cream 100G', 'material_type' => MaterialType::Fg, 'base_uom' => 'TUB'],
            ['material_code' => 'FG-0002', 'material_number' => 'Produk 2 Serum 30ML', 'material_type' => MaterialType::Fg, 'base_uom' => 'BTL'],
            ['material_code' => 'FG-0003', 'material_number' => 'Produk 3 Lotion 250ML', 'material_type' => MaterialType::Fg, 'base_uom' => 'BTL'],
            ['material_code' => 'BLK-0001', 'material_number' => 'Bulk Formula Cream A', 'material_type' => MaterialType::Bulk, 'base_uom' => 'KG'],
            ['material_code' => 'BLK-0002', 'material_number' => 'Bulk Serum Vitamin C', 'material_type' => MaterialType::Bulk, 'base_uom' => 'KG'],
            ['material_code' => 'MAT-0101', 'material_number' => 'Active Base Emulsion', 'material_type' => MaterialType::Component, 'base_uom' => 'KG'],
            ['material_code' => 'MAT-0102', 'material_number' => 'Non-Ionic Emulsifier', 'material_type' => MaterialType::Component, 'base_uom' => 'KG'],
            ['material_code' => 'MAT-0103', 'material_number' => 'Preservative Blend', 'material_type' => MaterialType::Component, 'base_uom' => 'G'],
            ['material_code' => 'MAT-0104', 'material_number' => 'Botanical Fragrance', 'material_type' => MaterialType::Component, 'base_uom' => 'G'],
            ['material_code' => 'MAT-0105', 'material_number' => 'Purified Water USP', 'material_type' => MaterialType::Component, 'base_uom' => 'L'],
            ['material_code' => 'MAT-0106', 'material_number' => 'Ascorbic Acid 99%', 'material_type' => MaterialType::Component, 'base_uom' => 'KG'],
            ['material_code' => 'MAT-0107', 'material_number' => 'Hyaluronic Acid Gel', 'material_type' => MaterialType::Component, 'base_uom' => 'KG'],
            ['material_code' => 'MAT-0258', 'material_number' => 'Material 258 Laminated Tube 100G', 'material_type' => MaterialType::Component, 'base_uom' => 'EA'],
            ['material_code' => 'MAT-0259', 'material_number' => 'Dropper Bottle Amber 30ML', 'material_type' => MaterialType::Component, 'base_uom' => 'EA'],
            ['material_code' => 'MAT-0260', 'material_number' => 'Carton Box Secondary 30ML', 'material_type' => MaterialType::Other, 'base_uom' => 'EA'],
            ['material_code' => 'FG-0004', 'material_number' => 'Produk 4 Sunscreen SPF50 50ML', 'material_type' => MaterialType::Fg, 'base_uom' => 'TUB'],
            ['material_code' => 'FG-0005', 'material_number' => 'Produk 5 Micellar Water 200ML', 'material_type' => MaterialType::Fg, 'base_uom' => 'BTL'],
            ['material_code' => 'BLK-0003', 'material_number' => 'Bulk Lotion Hydrating B', 'material_type' => MaterialType::Bulk, 'base_uom' => 'KG'],
            ['material_code' => 'BLK-0004', 'material_number' => 'Bulk Sunscreen SPF50', 'material_type' => MaterialType::Bulk, 'base_uom' => 'KG'],
            ['material_code' => 'BLK-0005', 'material_number' => 'Bulk Micellar Solution', 'material_type' => MaterialType::Bulk, 'base_uom' => 'L'],
            ['material_code' => 'MAT-0301', 'material_number' => 'Niacinamide USP Grade', 'material_type' => MaterialType::Component, 'base_uom' => 'KG'],
            ['material_code' => 'MAT-0302', 'material_number' => 'Zinc Oxide Microfine', 'material_type' => MaterialType::Component, 'base_uom' => 'KG'],
            ['material_code' => 'MAT-0303', 'material_number' => 'Tocopherol Acetate (Vit E)', 'material_type' => MaterialType::Component, 'base_uom' => 'G'],
            ['material_code' => 'MAT-0304', 'material_number' => 'Glycerin Vegetable 99.5%', 'material_type' => MaterialType::Component, 'base_uom' => 'KG'],
            ['material_code' => 'MAT-0305', 'material_number' => 'Caprylyl Glycol', 'material_type' => MaterialType::Component, 'base_uom' => 'G'],
            ['material_code' => 'MAT-0306', 'material_number' => 'Pump Bottle 250ML White', 'material_type' => MaterialType::Component, 'base_uom' => 'EA'],
            ['material_code' => 'MAT-0307', 'material_number' => 'Flip-Top Tube 50ML', 'material_type' => MaterialType::Component, 'base_uom' => 'EA'],
            ['material_code' => 'MAT-0308', 'material_number' => 'Shrink Sleeve Label 200ML', 'material_type' => MaterialType::Other, 'base_uom' => 'EA'],
        ];

        foreach ($materials as $materialData) {
            Material::updateOrCreate(
                ['material_code' => $materialData['material_code']],
                $materialData
            );
        }
    }
}
