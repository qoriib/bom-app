<?php

namespace Database\Factories;

use App\Enums\ProposalItemChangeOption;
use App\Enums\ProposalItemChangeStatus;
use App\Models\BomChangeProposal;
use App\Models\BomProposalItem;
use App\Models\Material;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BomProposalItem>
 */
class BomProposalItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bom_change_proposal_id' => BomChangeProposal::factory(),
            'original_snapshot_item_id' => null,
            'item_no' => fake()->numerify('0###'),
            'item_id_code' => fake()->optional()->bothify('A##'),
            'component_id' => Material::factory(),
            'bom_component_name' => fake()->words(3, true),
            'item_category' => 'L',
            'quantity' => fake()->randomFloat(4, 1, 500),
            'uom' => fake()->randomElement(['KG', 'G', 'L', 'EA']),
            'item_change_no' => null,
            'storage_location' => 'SL01',
            'alt_item' => null,
            'item_group' => null,
            'strategy' => null,
            'priority' => null,
            'usage_probability' => 100.00,
            'change_status' => ProposalItemChangeStatus::NoChange,
            'change_option' => ProposalItemChangeOption::None,
            'item_remark' => null,
        ];
    }
}
