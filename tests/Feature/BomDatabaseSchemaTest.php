<?php

use App\Enums\ProposalStatus;
use App\Enums\UserRole;
use App\Models\BomChangeProposal;
use App\Models\BomComparisonLog;
use App\Models\BomProposalItem;
use App\Models\BomWorkflowHistory;
use App\Models\Material;
use App\Models\SapBomSnapshot;
use App\Models\SapBomSnapshotItem;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('all bom tables and expected columns exist', function () {
    expect(Schema::hasColumns('users', ['id', 'name', 'email', 'password', 'role', 'is_active']))->toBeTrue()
        ->and(Schema::hasColumns('materials', ['id', 'material_code', 'material_number', 'material_type', 'base_uom']))->toBeTrue()
        ->and(Schema::hasColumns('sap_bom_snapshots', ['id', 'material_id', 'plant', 'bom_usage', 'bom_number', 'alt_bom', 'bom_status', 'base_quantity', 'base_uom', 'header_change_no', 'source_type', 'uploaded_by']))->toBeTrue()
        ->and(Schema::hasColumns('sap_bom_snapshot_items', ['id', 'sap_bom_snapshot_id', 'item_no', 'component_id', 'bom_component_name', 'quantity', 'uom']))->toBeTrue()
        ->and(Schema::hasColumns('bom_change_proposals', ['id', 'proposal_code', 'base_snapshot_id', 'updated_sap_snapshot_id', 'status', 'created_by', 'reviewed_by', 'approved_by']))->toBeTrue()
        ->and(Schema::hasColumns('bom_proposal_items', ['id', 'bom_change_proposal_id', 'original_snapshot_item_id', 'component_id', 'change_status', 'change_option']))->toBeTrue()
        ->and(Schema::hasColumns('bom_comparison_logs', ['id', 'bom_change_proposal_id', 'comparison_stage', 'component_id', 'comparison_remark', 'is_matched', 'created_by']))->toBeTrue()
        ->and(Schema::hasColumns('bom_workflow_histories', ['id', 'bom_change_proposal_id', 'actor_id', 'actor_role', 'action', 'comment']))->toBeTrue();
});

test('database seeder populates bom workflow data with working relationships', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(5)
        ->and(Material::count())->toBe(28)
        ->and(SapBomSnapshot::count())->toBe(19)
        ->and(SapBomSnapshotItem::count())->toBe(58)
        ->and(BomChangeProposal::count())->toBe(25)
        ->and(BomProposalItem::count())->toBe(72)
        ->and(BomComparisonLog::count())->toBe(23)
        ->and(BomWorkflowHistory::count())->toBe(46);

    $proposal = BomChangeProposal::with([
        'baseSnapshot.material',
        'baseSnapshot.items.component',
        'updatedSapSnapshot.items',
        'creator',
        'reviewer',
        'approver',
        'items.component',
        'comparisonLogs',
        'workflowHistories.actor',
    ])->where('proposal_code', 'PROP-2026-0001')->firstOrFail();

    expect($proposal->status)->toBe(ProposalStatus::ReadyForActivation)
        ->and($proposal->creator->role)->toBe(UserRole::Administrator)
        ->and($proposal->reviewer->role)->toBe(UserRole::Reviewer)
        ->and($proposal->approver->role)->toBe(UserRole::Approver)
        ->and($proposal->baseSnapshot->material->material_code)->toBe('BLK-0001')
        ->and($proposal->items)->toHaveCount(5)
        ->and($proposal->comparisonLogs)->toHaveCount(4)
        ->and($proposal->workflowHistories)->toHaveCount(5);
});

test('factories create valid bom records', function () {
    $user = User::factory()->reviewer()->create();
    $snapshot = SapBomSnapshot::factory()->create(['uploaded_by' => $user->id]);
    $snapshotItem = SapBomSnapshotItem::factory()->create(['sap_bom_snapshot_id' => $snapshot->id]);
    $proposal = BomChangeProposal::factory()->create([
        'base_snapshot_id' => $snapshot->id,
        'created_by' => $user->id,
    ]);
    $proposalItem = BomProposalItem::factory()->create([
        'bom_change_proposal_id' => $proposal->id,
        'original_snapshot_item_id' => $snapshotItem->id,
    ]);

    expect($user->role)->toBe(UserRole::Reviewer)
        ->and($proposalItem->originalSnapshotItem->id)->toBe($snapshotItem->id)
        ->and($proposalItem->proposal->id)->toBe($proposal->id);
});
