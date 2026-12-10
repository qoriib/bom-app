<?php

namespace Database\Factories;

use App\Enums\ProposalStatus;
use App\Models\BomChangeProposal;
use App\Models\SapBomSnapshot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BomChangeProposal>
 */
class BomChangeProposalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'proposal_code' => strtoupper(fake()->unique()->bothify('PROP-2026-####')),
            'base_snapshot_id' => SapBomSnapshot::factory(),
            'updated_sap_snapshot_id' => null,
            'target_change_no' => null,
            'reference_code' => fake()->bothify('REF-###'),
            'pack_size' => '100G',
            'proposed_base_quantity' => 1000.0000,
            'proposed_base_uom' => 'KG',
            'notes' => fake()->sentence(),
            'status' => ProposalStatus::Draft,
            'created_by' => User::factory(),
            'reviewed_by' => null,
            'reviewed_at' => null,
            'approved_by' => null,
            'approved_at' => null,
        ];
    }
}
