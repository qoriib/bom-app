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
        $itemNo = fake()->numerify('0###');
        $qty = fake()->randomFloat(4, 1, 500);
        $uom = fake()->randomElement(['KG', 'G', 'L', 'EA']);

        return [
            'sap_bom_snapshot_id' => SapBomSnapshot::factory(),
            'item_no' => $itemNo,
            'item_id_code' => fake()->optional()->bothify('A##'),
            'component_id' => Material::factory()->component(),
            'bom_component_name' => fake()->words(3, true),
            'item_category' => 'L',
            'bom_category' => 'M',
            'quantity' => $qty,
            'uom' => $uom,
            'item_change_no' => null,
            'deletion_indicator' => null,
            'strategy' => '2',
            'item_group' => null,
            'storage_location' => 'SL01',
            'alt_item' => null,
            'usage_probability' => 100.00,
            'costing' => 'X',
            'priority' => '1',
            'sap_flag' => '1',
            'combine_key' => "SAP|{$itemNo}|".number_format($qty, 4, '.', '')."|{$uom}",
            'valid_from' => now()->subMonths(3)->toDateString(),
            'valid_to' => now()->addYears(5)->toDateString(),
        ];
    }

    public function nonStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'item_category' => 'N',
        ]);
    }
}
