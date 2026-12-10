<?php

namespace Database\Factories;

use App\Enums\SapSourceType;
use App\Models\Material;
use App\Models\SapBomSnapshot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SapBomSnapshot>
 */
class SapBomSnapshotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'material_id' => Material::factory(),
            'plant' => '0100',
            'bom_usage' => '1',
            'bom_number' => fake()->numerify('0000####'),
            'alt_bom' => '1',
            'bom_status' => '1',
            'base_quantity' => 1000.0000,
            'base_uom' => 'KG',
            'header_change_no' => fake()->optional()->bothify('ECN-2026-###'),
            'bom_description' => fake()->sentence(4),
            'valid_from' => now()->subMonths(3)->toDateString(),
            'valid_to' => now()->addYears(5)->toDateString(),
            'source_type' => SapSourceType::SapInitial,
            'source_filename' => 'sap_bom_export.xlsx',
            'uploaded_by' => User::factory(),
        ];
    }

    public function updated(): static
    {
        return $this->state(fn (array $attributes) => [
            'source_type' => SapSourceType::SapUpdated,
            'source_filename' => 'sap_bom_updated.xlsx',
        ]);
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'source_type' => SapSourceType::SapVerified,
            'source_filename' => 'sap_bom_verified.xlsx',
        ]);
    }
}
