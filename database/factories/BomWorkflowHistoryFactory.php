<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\WorkflowAction;
use App\Models\BomChangeProposal;
use App\Models\BomWorkflowHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BomWorkflowHistory>
 */
class BomWorkflowHistoryFactory extends Factory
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
            'actor_id' => User::factory(),
            'actor_role' => UserRole::Administrator,
            'action' => WorkflowAction::Submit,
            'comment' => fake()->sentence(),
            'created_at' => now(),
        ];
    }
}
