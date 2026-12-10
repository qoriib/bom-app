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
            'bom_no_doc' => fake()->numerify('0000####'),
            'product_code' => strtoupper(fake()->bothify('BLK-####')),
            'reference_code' => fake()->bothify('REF-###'),
            'issued_date' => now()->toDateString(),
            'batch_size' => 1000.0000,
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

    public function submittedToReviewer(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProposalStatus::SubmittedToReviewer,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProposalStatus::Approved,
            'reviewed_by' => User::factory()->reviewer(),
            'reviewed_at' => now()->subDays(2),
            'approved_by' => User::factory()->approver(),
            'approved_at' => now()->subDay(),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProposalStatus::Completed,
            'target_change_no' => strtoupper(fake()->bothify('ECN-2026-###')),
            'reviewed_by' => User::factory()->reviewer(),
            'reviewed_at' => now()->subDays(3),
            'approved_by' => User::factory()->approver(),
            'approved_at' => now()->subDays(2),
        ]);
    }
}
