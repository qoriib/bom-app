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
        $proposals = BomChangeProposal::all()->keyBy('proposal_code');
        $materials = Material::all()->keyBy('material_code');

        $logs = [
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0001']->id,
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
                'bom_change_proposal_id' => $proposals['PROP-2026-0001']->id,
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
                'bom_change_proposal_id' => $proposals['PROP-2026-0001']->id,
                'comparison_stage' => ComparisonStage::SapActualVsProposal,
                'item_no' => '0010',
                'component_id' => $materials['MAT-0101']->id,
                'field_name' => 'quantity',
                'old_value' => '260.0000 KG',
                'new_value' => '260.0000 KG',
                'comparison_remark' => 'Matched',
                'is_matched' => true,
                'created_by' => $admin->id,
                'created_at' => now()->subHours(6),
            ],
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0001']->id,
                'comparison_stage' => ComparisonStage::SapActualVsProposal,
                'item_no' => '0050',
                'component_id' => $materials['MAT-0104']->id,
                'field_name' => 'quantity',
                'old_value' => '100.0000 G',
                'new_value' => '100.0000 G',
                'comparison_remark' => 'Matched',
                'is_matched' => true,
                'created_by' => $admin->id,
                'created_at' => now()->subHours(6),
            ],
            // Mismatch example on PROP-2026-0008
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0008']->id,
                'comparison_stage' => ComparisonStage::ProposalVsBase,
                'item_no' => '0010',
                'component_id' => $materials['MAT-0106']->id,
                'field_name' => 'quantity',
                'old_value' => '75.0000',
                'new_value' => '80.0000',
                'comparison_remark' => 'Change',
                'is_matched' => false,
                'created_by' => $admin->id,
                'created_at' => now()->subDays(6),
            ],
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0008']->id,
                'comparison_stage' => ComparisonStage::SapActualVsProposal,
                'item_no' => '0010',
                'component_id' => $materials['MAT-0106']->id,
                'field_name' => 'quantity',
                'old_value' => '80.0000 KG',
                'new_value' => '85.0000 KG',
                'comparison_remark' => 'Mismatch',
                'is_matched' => false,
                'created_by' => $admin->id,
                'created_at' => now()->subHours(4),
            ],
            // Completed example on PROP-2026-0009
            [
                'bom_change_proposal_id' => $proposals['PROP-2026-0009']->id,
                'comparison_stage' => ComparisonStage::SapActualVsProposal,
                'item_no' => '0030',
                'component_id' => $materials['MAT-0260']->id,
                'field_name' => 'item_presence',
                'old_value' => 'DELETE',
                'new_value' => 'TERHAPUS DI SAP',
                'comparison_remark' => 'Matched',
                'is_matched' => true,
                'created_by' => $admin->id,
                'created_at' => now()->subDays(7),
            ],
        ];

        foreach ($logs as $logData) {
            BomComparisonLog::create($logData);
        }

        // Additional comparison logs for PROP-2026-0010 .. PROP-2026-0025
        for ($num = 10; $num <= 25; $num++) {
            $code = 'PROP-2026-'.str_pad((string) $num, 4, '0', STR_PAD_LEFT);
            $prop = $proposals[$code];
            $firstItem = $prop->items()->first();
            if ($firstItem) {
                BomComparisonLog::create([
                    'bom_change_proposal_id' => $prop->id,
                    'comparison_stage' => ComparisonStage::ProposalVsBase,
                    'item_no' => $firstItem->item_no,
                    'component_id' => $firstItem->component_id,
                    'field_name' => 'change_option',
                    'old_value' => 'NONE',
                    'new_value' => $firstItem->change_option->value,
                    'comparison_remark' => 'Change',
                    'is_matched' => false,
                    'created_by' => $admin->id,
                    'created_at' => now()->subDays(26 - $num),
                ]);
            }
        }
    }
}
