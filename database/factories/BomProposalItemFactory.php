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
        $itemNo = fake()->numerify('0###');
        $qty = fake()->randomFloat(4, 1, 500);
        $uom = fake()->randomElement(['KG', 'G', 'L', 'EA']);

        return [
            'bom_change_proposal_id' => BomChangeProposal::factory(),
            'original_snapshot_item_id' => null,
            'item_no' => $itemNo,
            'item_id_code' => fake()->optional()->bothify('A##'),
            'component_id' => Material::factory()->component(),
            'bom_component_name' => fake()->words(3, true),
            'item_category' => 'L',
            'quantity' => $qty,
            'uom' => $uom,
            'item_change_no' => null,
            'storage_location' => 'SL01',
            'alt_item' => null,
            'alt_item_group' => null,
            'item_group' => null,
            'strategy' => '2',
            'priority' => '1',
            'usage_probability' => 100.00,
            'combine_key' => "PROP|{$itemNo}|".number_format($qty, 4, '.', '')."|{$uom}",
            'change_status' => ProposalItemChangeStatus::NoChange,
            'auto_remark' => 'No Change',
            'change_option' => ProposalItemChangeOption::None,
            'option_code' => null,
            'item_remark' => null,
            'is_deleted_component' => false,
        ];
    }

    public function added(): static
    {
        return $this->state(fn (array $attributes) => [
            'change_status' => ProposalItemChangeStatus::Change,
            'auto_remark' => 'Change',
            'change_option' => ProposalItemChangeOption::Add,
            'option_code' => 'A',
        ]);
    }

    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'change_status' => ProposalItemChangeStatus::Change,
            'auto_remark' => 'Change',
            'change_option' => ProposalItemChangeOption::Delete,
            'option_code' => 'D',
            'is_deleted_component' => true,
        ]);
    }

    public function changedQty(): static
    {
        return $this->state(fn (array $attributes) => [
            'change_status' => ProposalItemChangeStatus::Change,
            'auto_remark' => 'Change',
            'change_option' => ProposalItemChangeOption::ChangeQty,
            'option_code' => 'C',
        ]);
    }

    public function discontinued(): static
    {
        return $this->state(fn (array $attributes) => [
            'change_status' => ProposalItemChangeStatus::Change,
            'auto_remark' => 'Change',
            'change_option' => ProposalItemChangeOption::Discontinue,
            'option_code' => 'DC',
            'is_deleted_component' => true,
        ]);
    }

    public function reactivated(): static
    {
        return $this->state(fn (array $attributes) => [
            'change_status' => ProposalItemChangeStatus::Change,
            'auto_remark' => 'Change',
            'change_option' => ProposalItemChangeOption::Reactive,
            'option_code' => 'R',
        ]);
    }
}
