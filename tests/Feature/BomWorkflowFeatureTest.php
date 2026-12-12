<?php

use App\Enums\ProposalItemChangeOption;
use App\Enums\ProposalItemChangeStatus;
use App\Enums\ProposalStatus;
use App\Enums\UserRole;
use App\Models\BomChangeProposal;
use App\Models\Material;
use App\Models\SapBomSnapshot;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

test('guests are redirected to login and role middleware enforces access', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));

    $requester = User::factory()->requester()->create();
    $this->actingAs($requester)
        ->get(route('bom-proposals.create'))
        ->assertOk();
    $this->actingAs($requester)
        ->get(route('sap-snapshots.create'))
        ->assertForbidden();

    $admin = User::factory()->administrator()->create();
    $this->actingAs($admin)
        ->get(route('bom-proposals.create'))
        ->assertForbidden();
    $this->actingAs($admin)
        ->get(route('reviews.index'))
        ->assertForbidden();
    $this->actingAs($admin)
        ->get(route('approvals.index'))
        ->assertForbidden();

    $reviewer = User::factory()->reviewer()->create();
    $this->actingAs($reviewer)
        ->get(route('users.index'))
        ->assertForbidden();

    $this->actingAs($reviewer)
        ->get(route('reviews.index'))
        ->assertOk();

    $inactive = User::factory()->create(['is_active' => false]);
    $this->actingAs($inactive)
        ->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

test('administrator can import sap snapshot csv and lookup by code and change number', function () {
    $admin = User::factory()->create(['role' => UserRole::Administrator]);

    $csvContent = implode("\n", [
        'Material,Material Number,Plnt,BOM Usg,BOM,AltBOM,BOM St.,Base quantity,UoM,Change No.,Item,Component,BOM component,ICt,Quantity,Item UoM',
        'BLK-9001,Bulk Test 9001,0100,1,00000099,1,1,1000,KG,ECN-2026-099,0010,MAT-901,Raw Active,L,200,KG',
        'BLK-9001,Bulk Test 9001,0100,1,00000099,1,1,1000,KG,ECN-2026-099,0020,MAT-902,Purified Water,L,800,L',
    ]);

    $file = UploadedFile::fake()->createWithContent('sap_export.csv', $csvContent);

    $this->actingAs($admin)
        ->post(route('sap-snapshots.store'), [
            'file' => $file,
            'source_type' => 'SAP_INITIAL',
        ])
        ->assertRedirect();

    $snapshot = SapBomSnapshot::where('bom_number', '00000099')->firstOrFail();
    expect($snapshot->items)->toHaveCount(2)
        ->and($snapshot->header_change_no)->toBe('ECN-2026-099');

    $this->actingAs($admin)
        ->getJson(route('sap-snapshots.lookup', ['material_code' => 'BLK-9001', 'change_no' => 'ECN-2026-099']))
        ->assertOk()
        ->assertJsonCount(1);
});

test('full bom proposal workflow from creation to review, approval, sap reconciliation, and activation', function () {
    $this->seed(DatabaseSeeder::class);

    $requester = User::where('email', 'requester@bomapp.test')->firstOrFail();
    $admin = User::where('email', 'admin@bomapp.test')->firstOrFail();
    $reviewer = User::where('email', 'reviewer@bomapp.test')->firstOrFail();
    $approver = User::where('email', 'approver@bomapp.test')->firstOrFail();

    $baseSnapshot = SapBomSnapshot::with('items')->where('bom_number', '00000001')->firstOrFail();
    $firstItem = $baseSnapshot->items->firstWhere('item_no', '0010');
    $secondItem = $baseSnapshot->items->firstWhere('item_no', '0020');

    // 1. Requester creates & submits proposal
    $this->actingAs($requester)
        ->post(route('bom-proposals.store'), [
            'base_snapshot_id' => $baseSnapshot->id,
            'target_change_no' => 'ECN-2026-777',
            'proposed_base_quantity' => 1000,
            'proposed_base_uom' => 'KG',
            'submit_after_save' => '1',
            'items' => [
                [
                    'original_snapshot_item_id' => $firstItem->id,
                    'item_no' => $firstItem->item_no,
                    'component_id' => $firstItem->component_id,
                    'item_category' => 'L',
                    'quantity' => 275,
                    'uom' => 'KG',
                    'change_option' => ProposalItemChangeOption::ChangeQty->value,
                    'item_remark' => 'Adjust qty to 275',
                ],
                [
                    'original_snapshot_item_id' => $secondItem->id,
                    'item_no' => $secondItem->item_no,
                    'component_id' => $secondItem->component_id,
                    'item_category' => 'L',
                    'quantity' => (float) $secondItem->quantity,
                    'uom' => $secondItem->uom,
                    'change_option' => ProposalItemChangeOption::None->value,
                ],
            ],
        ])
        ->assertRedirect();

    $proposal = BomChangeProposal::latest('id')->firstOrFail();
    expect($proposal->status)->toBe(ProposalStatus::SubmittedToReviewer)
        ->and($proposal->items()->where('item_no', '0010')->first()->change_status)->toBe(ProposalItemChangeStatus::Change)
        ->and($proposal->items()->where('item_no', '0020')->first()->change_status)->toBe(ProposalItemChangeStatus::NoChange);

    // 2. Reviewer approves
    $this->actingAs($reviewer)
        ->post(route('reviews.approve', $proposal), ['comment' => 'OK'])
        ->assertRedirect(route('reviews.index'));

    expect($proposal->fresh()->status)->toBe(ProposalStatus::SubmittedToApprover);

    // 3. Approver approves
    $this->actingAs($approver)
        ->post(route('approvals.approve', $proposal), ['comment' => 'Approved for SAP'])
        ->assertRedirect(route('approvals.index'));

    expect($proposal->fresh()->status)->toBe(ProposalStatus::Approved);

    // 4. Upload matching SAP result & compare
    $sapCsv = implode("\n", [
        'Material,Material Number,Plnt,BOM Usg,BOM,AltBOM,BOM St.,Base quantity,UoM,Change No.,Item,Component,BOM component,ICt,Quantity,Item UoM',
        "BLK-0001,Bulk Formula Cream A,0100,1,00000001,1,1,1000,KG,ECN-2026-777,0010,{$firstItem->component->material_code},Active Base,L,275,KG",
        "BLK-0001,Bulk Formula Cream A,0100,1,00000001,1,1,1000,KG,ECN-2026-777,0020,{$secondItem->component->material_code},Emulsifier,L,50,KG",
    ]);

    $this->actingAs($admin)
        ->post(route('reconciliations.upload-sap', $proposal), [
            'target_change_no' => 'ECN-2026-777',
            'file' => UploadedFile::fake()->createWithContent('sap_updated.csv', $sapCsv),
        ])
        ->assertRedirect(route('reconciliations.show', $proposal));

    expect($proposal->fresh()->status)->toBe(ProposalStatus::SapReconciliationPending);

    // 5. Mark matched & send to activation
    $this->actingAs($admin)
        ->post(route('reconciliations.mark-matched', $proposal))
        ->assertRedirect(route('reconciliations.show', $proposal));

    expect($proposal->fresh()->status)->toBe(ProposalStatus::ReadyForActivation);

    $this->actingAs($admin)
        ->post(route('reconciliations.send-to-activation', $proposal))
        ->assertRedirect(route('reconciliations.show', $proposal));

    expect($proposal->fresh()->status)->toBe(ProposalStatus::Completed);

    // 6. Export audit trail (HTML & CSV)
    $this->actingAs($admin)
        ->get(route('reconciliations.audit-trail.export', $proposal))
        ->assertOk()
        ->assertSee('BILL OF MATERIAL PROPOSAL')
        ->assertSee('Department of Supply Chain')
        ->assertSee('Old deleted component')
        ->assertSee($proposal->proposal_code);

    $this->actingAs($admin)
        ->get(route('reconciliations.audit-trail.export', ['proposal' => $proposal, 'format' => 'csv']))
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');
});

test('administrator can manage materials and user roles', function () {
    $admin = User::factory()->create(['role' => UserRole::Administrator]);
    $targetUser = User::factory()->create(['role' => UserRole::Reviewer, 'is_active' => true]);

    $this->actingAs($admin)
        ->post(route('materials.store'), [
            'material_code' => 'MAT-NEW-01',
            'material_number' => 'New Component',
            'material_type' => 'COMPONENT',
            'base_uom' => 'KG',
        ])
        ->assertRedirect(route('materials.index'));

    expect(Material::where('material_code', 'MAT-NEW-01')->exists())->toBeTrue();

    $this->actingAs($admin)
        ->getJson(route('materials.search', ['q' => 'MAT-NEW']))
        ->assertOk()
        ->assertJsonCount(1);

    $this->actingAs($admin)
        ->patch(route('users.update-role', $targetUser), ['role' => 'approver'])
        ->assertRedirect(route('users.index'));

    expect($targetUser->fresh()->role)->toBe(UserRole::Approver);

    $this->actingAs($admin)
        ->patch(route('users.toggle-status', $targetUser))
        ->assertRedirect(route('users.index'));

    expect($targetUser->fresh()->is_active)->toBeFalse();
});

test('all bootstrap 5 auth and dashboard views render without errors', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get(route('login'))->assertOk()->assertSee('Bill of Material');

    $requester = User::where('email', 'requester@bomapp.test')->firstOrFail();
    $admin = User::where('email', 'admin@bomapp.test')->firstOrFail();
    $reviewer = User::where('email', 'reviewer@bomapp.test')->firstOrFail();
    $approver = User::where('email', 'approver@bomapp.test')->firstOrFail();
    $proposal = BomChangeProposal::where('proposal_code', 'PROP-2026-0001')->firstOrFail();

    $this->actingAs($admin)->get(route('dashboard'))->assertOk();
    $this->actingAs($admin)->get(route('sap-snapshots.index'))->assertOk();
    $this->actingAs($admin)->get(route('sap-snapshots.create'))->assertOk();
    $this->actingAs($requester)->get(route('bom-proposals.create', ['material_code' => 'BLK-0001']))->assertOk()->assertSee('Bulk Formula Cream A');
    $this->actingAs($admin)->get(route('bom-proposals.show', $proposal))->assertOk();
    $this->actingAs($reviewer)->get(route('reviews.index'))->assertOk();
    $this->actingAs($approver)->get(route('approvals.index'))->assertOk();
    $this->actingAs($admin)->get(route('reconciliations.show', $proposal))->assertOk();
    $this->actingAs($admin)->get(route('materials.index'))->assertOk();
    $this->actingAs($admin)->get(route('users.index'))->assertOk();

    // Proposal needing revision shows revision comment on edit page
    $revisionProposal = BomChangeProposal::where('proposal_code', 'PROP-2026-0004')->firstOrFail();
    $this->actingAs($requester)
        ->get(route('bom-proposals.edit', $revisionProposal))
        ->assertOk()
        ->assertSee('Catatan Revisi')
        ->assertSee('Mohon lampirkan nomor referensi SFF dari tim Packaging.');
});

test('strict validation and workflow state guards reject invalid inputs', function () {
    $this->seed(DatabaseSeeder::class);

    $requester = User::where('email', 'requester@bomapp.test')->firstOrFail();
    $admin = User::where('email', 'admin@bomapp.test')->firstOrFail();
    $reviewer = User::where('email', 'reviewer@bomapp.test')->firstOrFail();
    $proposalDraft = BomChangeProposal::where('proposal_code', 'PROP-2026-0002')->firstOrFail();
    $baseSnapshot = SapBomSnapshot::with('items')->where('bom_number', '00000001')->firstOrFail();
    $firstItem = $baseSnapshot->items->first();

    // Non-delete item with quantity 0 must fail
    $this->actingAs($requester)
        ->post(route('bom-proposals.store'), [
            'base_snapshot_id' => $baseSnapshot->id,
            'proposed_base_quantity' => 1000,
            'proposed_base_uom' => 'KG',
            'items' => [
                [
                    'original_snapshot_item_id' => $firstItem->id,
                    'item_no' => '0010',
                    'component_id' => $firstItem->component_id,
                    'item_category' => 'L',
                    'quantity' => 0,
                    'uom' => 'KG',
                    'change_option' => ProposalItemChangeOption::ChangeQty->value,
                ],
            ],
        ])
        ->assertSessionHasErrors(['items.0.quantity']);

    // Reject with short comment (< 5 chars) must fail
    $this->actingAs($reviewer)
        ->post(route('reviews.reject', $proposalDraft), ['comment' => 'no'])
        ->assertSessionHasErrors(['comment']);

    // Upload SAP result on non-approved proposal must be blocked
    $this->actingAs($admin)
        ->post(route('reconciliations.upload-sap', $proposalDraft), [
            'target_change_no' => 'ECN-999',
            'file' => UploadedFile::fake()->createWithContent('sap.csv', 'Material,Component'),
        ])
        ->assertSessionHas('error');

    // Admin cannot deactivate own account
    $this->actingAs($admin)
        ->patch(route('users.toggle-status', $admin))
        ->assertSessionHas('error');
    expect($admin->fresh()->is_active)->toBeTrue();

    // Excel template in public/templates exists and is downloadable
    $templatePath = public_path('templates/template-sap-bom-import.xlsx');
    expect(file_exists($templatePath))->toBeTrue();

    $this->actingAs($admin)
        ->get(route('sap-snapshots.template'))
        ->assertOk()
        ->assertHeader('content-disposition', 'attachment; filename=template-sap-bom-import.xlsx');

    $this->actingAs($admin)
        ->get(route('sap-snapshots.template', ['proposal_id' => $proposalDraft->id]))
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    // Public Excel template can be imported directly
    $uploadedXlsx = new UploadedFile(
        $templatePath,
        'template-sap-bom-import.xlsx',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        null,
        true
    );
    $this->actingAs($admin)
        ->post(route('sap-snapshots.store'), [
            'file' => $uploadedXlsx,
            'source_type' => 'SAP_INITIAL',
        ])
        ->assertRedirect();

    $xlsxSnapshot = SapBomSnapshot::with('items')
        ->where('bom_number', '00000082')
        ->where('header_change_no', '500000000720')
        ->firstOrFail();

    expect((float) $xlsxSnapshot->base_quantity)->toBe(135.575)
        ->and($xlsxSnapshot->base_uom)->toBe('KG')
        ->and($xlsxSnapshot->valid_from?->format('Y-m-d'))->toBe('2026-07-28')
        ->and($xlsxSnapshot->valid_to?->format('Y-m-d'))->toBe('2099-12-31')
        ->and($xlsxSnapshot->items)->toHaveCount(17)
        ->and((float) $xlsxSnapshot->items->firstWhere('item_no', '0180')->quantity)->toBe(11.45)
        ->and($xlsxSnapshot->items->firstWhere('item_no', '0020')->uom)->toBe('L')
        ->and($xlsxSnapshot->items->firstWhere('item_no', '0020')->item_category)->toBe('N');
});

test('every role is strictly restricted to its own domain actions', function () {
    $this->seed(DatabaseSeeder::class);

    $requester = User::where('email', 'requester@bomapp.test')->firstOrFail();
    $reviewer = User::where('email', 'reviewer@bomapp.test')->firstOrFail();
    $approver = User::where('email', 'approver@bomapp.test')->firstOrFail();
    $admin = User::where('email', 'admin@bomapp.test')->firstOrFail();
    $proposal = BomChangeProposal::where('proposal_code', 'PROP-2026-0002')->firstOrFail();

    // Requester cannot access review, approval, SAP import, reconciliation actions, materials write, or users
    $this->actingAs($requester)->get(route('reviews.index'))->assertForbidden();
    $this->actingAs($requester)->get(route('approvals.index'))->assertForbidden();
    $this->actingAs($requester)->get(route('sap-snapshots.create'))->assertForbidden();
    $this->actingAs($requester)->get(route('sap-snapshots.template'))->assertForbidden();
    $this->actingAs($requester)->post(route('reconciliations.mark-matched', $proposal))->assertForbidden();
    $this->actingAs($requester)->post(route('materials.store'), [])->assertForbidden();
    $this->actingAs($requester)->get(route('users.index'))->assertForbidden();

    // Reviewer cannot access proposal editor, approval, SAP import, reconciliation actions, materials write, or users
    $this->actingAs($reviewer)->get(route('bom-proposals.create'))->assertForbidden();
    $this->actingAs($reviewer)->get(route('bom-proposals.edit', $proposal))->assertForbidden();
    $this->actingAs($reviewer)->get(route('approvals.index'))->assertForbidden();
    $this->actingAs($reviewer)->get(route('sap-snapshots.create'))->assertForbidden();
    $this->actingAs($reviewer)->post(route('reconciliations.send-to-activation', $proposal))->assertForbidden();
    $this->actingAs($reviewer)->post(route('materials.store'), [])->assertForbidden();
    $this->actingAs($reviewer)->get(route('users.index'))->assertForbidden();

    // Approver cannot access proposal editor, review, SAP import, reconciliation actions, materials write, or users
    $this->actingAs($approver)->get(route('bom-proposals.create'))->assertForbidden();
    $this->actingAs($approver)->get(route('reviews.index'))->assertForbidden();
    $this->actingAs($approver)->get(route('sap-snapshots.create'))->assertForbidden();
    $this->actingAs($approver)->post(route('reconciliations.compare', $proposal))->assertForbidden();
    $this->actingAs($approver)->post(route('materials.store'), [])->assertForbidden();
    $this->actingAs($approver)->get(route('users.index'))->assertForbidden();

    // Administrator cannot create/edit/submit proposals, review, or approve
    $this->actingAs($admin)->get(route('bom-proposals.create'))->assertForbidden();
    $this->actingAs($admin)->post(route('bom-proposals.store'), [])->assertForbidden();
    $this->actingAs($admin)->get(route('bom-proposals.edit', $proposal))->assertForbidden();
    $this->actingAs($admin)->post(route('bom-proposals.submit-review', $proposal))->assertForbidden();
    $this->actingAs($admin)->get(route('reviews.index'))->assertForbidden();
    $this->actingAs($admin)->get(route('approvals.index'))->assertForbidden();
});
