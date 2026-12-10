<?php

namespace Database\Seeders;

use App\Enums\ComparisonStage;
use App\Models\BomChangeProposal;
use App\Models\BomComparisonLog;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;

class BomComparisonLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@bomapp.test')->firstOrFail();
        $proposal1 = BomChangeProposal::where('proposal_code', 'PROP-2026-0001')->firstOrFail();
        $materials = Material::all()->keyBy('material_code');

        $logs = [
            [
                'bom_change_proposal_id' => $proposal1->id,
                'comparison_stage' => ComparisonStage::ProposalVsBase,
                'item_no' => '0010',
                'component_id' => $materials['MAT-0101']->id,
                'field_name' => 'quantity',
                'old_value' => '250.0000',
                'new_value' => '260.0000',
                'comparison_remark' => 'Change',
                'is_matched' => false,
                'created_by' => $admin->id,
                'created_at' => now()->subDays(3),
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'comparison_stage' => ComparisonStage::ProposalVsBase,
                'item_no' => '0050',
                'component_id' => $materials['MAT-0104']->id,
                'field_name' => 'item_status',
                'old_value' => null,
                'new_value' => 'ADD (100.0000 G)',
                'comparison_remark' => 'Change',
                'is_matched' => false,
                'created_by' => $admin->id,
                'created_at' => now()->subDays(3),
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'comparison_stage' => ComparisonStage::SapActualVsProposal,
                'item_no' => '0010',
                'component_id' => $materials['MAT-0101']->id,
                'field_name' => 'quantity',
                'old_value' => '260.0000',
                'new_value' => '260.0000',
                'comparison_remark' => 'Matched',
                'is_matched' => true,
                'created_by' => $admin->id,
                'created_at' => now()->subHours(6),
            ],
            [
                'bom_change_proposal_id' => $proposal1->id,
                'comparison_stage' => ComparisonStage::SapActualVsProposal,
                'item_no' => '0050',
                'component_id' => $materials['MAT-0104']->id,
                'field_name' => 'quantity',
                'old_value' => '100.0000',
                'new_value' => '100.0000',
                'comparison_remark' => 'Matched',
                'is_matched' => true,
                'created_by' => $admin->id,
                'created_at' => now()->subHours(6),
            ],
        ];

        foreach ($logs as $logData) {
            BomComparisonLog::create($logData);
        }
    }
}
