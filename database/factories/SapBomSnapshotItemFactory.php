<?php

namespace Database\Factories;

use App\Models\Material;
use App\Models\SapBomSnapshot;
use App\Models\SapBomSnapshotItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SapBomSnapshotItem>
 */
class SapBomSnapshotItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sap_bom_snapshot_id' => SapBomSnapshot::factory(),
            'item_no' => fake()->numerify('0###'),
            'item_id_code' => fake()->optional()->bothify('A##'),
            'component_id' => Material::factory(),
            'bom_component_name' => fake()->words(3, true),
            'item_category' => 'L',
            'bom_category' => 'M',
            'quantity' => fake()->randomFloat(4, 1, 500),
            'uom' => fake()->randomElement(['KG', 'G', 'L', 'EA']),
            'item_change_no' => null,
            'deletion_indicator' => null,
            'strategy' => null,
            'item_group' => null,
            'storage_location' => 'SL01',
            'alt_item' => null,
            'usage_probability' => 100.00,
            'costing' => 'X',
            'priority' => null,
            'sap_flag' => '1',
            'valid_from' => now()->subMonths(3)->toDateString(),
            'valid_to' => now()->addYears(5)->toDateString(),
        ];
    }
}
