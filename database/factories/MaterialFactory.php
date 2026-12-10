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
        $type = fake()->randomElement(MaterialType::cases());

        return [
            'material_code' => strtoupper(fake()->unique()->bothify('MAT-####-??')),
            'material_number' => fake()->words(2, true),
            'material_type' => $type,
            'base_uom' => fake()->randomElement(['KG', 'TUB', 'L', 'EA', 'G']),
        ];
    }
}
