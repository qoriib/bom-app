<?php

namespace Database\Factories;

use App\Enums\MaterialType;
use App\Models\Material;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Material>
 */
class MaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'material_code' => strtoupper(fake()->unique()->bothify('MAT-####-??')),
            'material_number' => fake()->words(3, true),
            'material_type' => fake()->randomElement(MaterialType::cases()),
            'base_uom' => fake()->randomElement(['KG', 'TUB', 'L', 'EA', 'G']),
        ];
    }

    public function fg(): static
    {
        return $this->state(fn (array $attributes) => [
            'material_code' => strtoupper(fake()->unique()->bothify('FG-####')),
            'material_type' => MaterialType::Fg,
            'base_uom' => 'TUB',
        ]);
    }

    public function bulk(): static
    {
        return $this->state(fn (array $attributes) => [
            'material_code' => strtoupper(fake()->unique()->bothify('BLK-####')),
            'material_type' => MaterialType::Bulk,
            'base_uom' => 'KG',
        ]);
    }

    public function component(): static
    {
        return $this->state(fn (array $attributes) => [
            'material_code' => strtoupper(fake()->unique()->bothify('MAT-####')),
            'material_type' => MaterialType::Component,
            'base_uom' => fake()->randomElement(['KG', 'G', 'L', 'EA']),
        ]);
    }
}
