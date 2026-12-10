<?php

namespace Database\Factories;

use App\Enums\ComparisonStage;
use App\Models\BomChangeProposal;
use App\Models\BomComparisonLog;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BomComparisonLog>
 */
class BomComparisonLogFactory extends Factory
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
            'comparison_stage' => ComparisonStage::ProposalVsBase,
            'item_no' => '0010',
            'component_id' => Material::factory(),
            'field_name' => 'quantity',
            'old_value' => '100.0000',
            'new_value' => '120.0000',
            'comparison_remark' => 'Change',
            'is_matched' => false,
            'created_by' => User::factory(),
            'created_at' => now(),
        ];
    }
}
