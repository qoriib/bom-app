<?php

namespace App\Http\Controllers;

use App\Enums\ProposalItemChangeOption;
use App\Enums\ProposalStatus;
use App\Http\Requests\StoreBomProposalRequest;
use App\Http\Requests\UpdateBomProposalRequest;
use App\Http\Requests\WorkflowDecisionRequest;
use App\Models\BomChangeProposal;
use App\Models\Material;
use App\Models\SapBomSnapshot;
use App\Services\BomProposalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BomProposalController extends Controller
{
    public function __construct(
        private readonly BomProposalService $proposalService
    ) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::enum(ProposalStatus::class)],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = BomChangeProposal::with([
            'baseSnapshot.material',
            'creator',
            'reviewer',
            'approver',
        ])->withCount('items')->latest();

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search): void {
                $q->where('proposal_code', 'like', "%{$search}%")
                    ->orWhere('target_change_no', 'like', "%{$search}%")
                    ->orWhereHas('baseSnapshot.material', function ($mq) use ($search): void {
                        $mq->where('material_code', 'like', "%{$search}%")
                            ->orWhere('material_number', 'like', "%{$search}%");
                    });
            });
        }

        $proposals = $query->paginate(15)->withQueryString();

        $statusCounts = BomChangeProposal::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('bom-proposals.index', [
            'proposals' => $proposals,
            'statusCounts' => $statusCounts,
            'statuses' => ProposalStatus::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $validated = $request->validate([
            'snapshot_id' => ['nullable', 'integer', 'exists:sap_bom_snapshots,id'],
            'material_code' => ['nullable', 'string', 'max:64'],
            'change_no' => ['nullable', 'string', 'max:50'],
        ]);

        $snapshots = SapBomSnapshot::with(['material', 'items.component'])
            ->latest()
            ->get();

        $selectedSnapshot = null;
        if (! empty($validated['snapshot_id'])) {
            $selectedSnapshot = $snapshots->firstWhere('id', (int) $validated['snapshot_id']);
        } elseif (! empty($validated['material_code'])) {
            $code = strtolower(trim($validated['material_code']));
            $changeNo = strtolower(trim((string) ($validated['change_no'] ?? '')));

            $selectedSnapshot = $snapshots->first(function (SapBomSnapshot $snap) use ($code, $changeNo): bool {
                $codeMatch = str_contains(strtolower($snap->material->material_code), $code);
                if (! $codeMatch) {
                    return false;
                }

                return $changeNo === '' || str_contains(strtolower((string) $snap->header_change_no), $changeNo);
            });
        } else {
            $selectedSnapshot = $snapshots->first();
        }

        $materials = Material::orderBy('material_code')->get();
        $changeOptions = ProposalItemChangeOption::cases();

        return view('bom-proposals.create', compact(
            'snapshots',
            'selectedSnapshot',
            'materials',
            'changeOptions'
        ));
    }

    public function store(StoreBomProposalRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $proposal = $this->proposalService->createProposal($validated, $request->user());

        if (! empty($validated['submit_after_save'])) {
            $this->proposalService->submitToReviewer($proposal, $request->user());

            return redirect()
                ->route('bom-proposals.show', $proposal)
                ->with('success', "Proposal {$proposal->proposal_code} berhasil disimpan dan dikirim ke Reviewer.");
        }

        return redirect()
            ->route('bom-proposals.edit', $proposal)
            ->with('success', "Draft proposal {$proposal->proposal_code} berhasil dibuat.");
    }

    public function show(BomChangeProposal $proposal): View
    {
        $proposal->load([
            'baseSnapshot.material',
            'baseSnapshot.items.component',
            'updatedSapSnapshot.items.component',
            'items.component',
            'items.originalSnapshotItem',
            'comparisonLogs.component',
            'workflowHistories.actor',
            'creator',
            'reviewer',
            'approver',
        ]);

        return view('bom-proposals.show', compact('proposal'));
    }

    public function edit(BomChangeProposal $proposal): View|RedirectResponse
    {
        if (! in_array($proposal->status, [ProposalStatus::Draft, ProposalStatus::RevisionNeeded], true)) {
            return redirect()
                ->route('bom-proposals.show', $proposal)
                ->with('error', 'Proposal hanya dapat diedit saat berstatus DRAFT atau REVISION_NEEDED.');
        }

        $proposal->load([
            'baseSnapshot.material',
            'baseSnapshot.items.component',
            'items.component',
            'workflowHistories.actor',
        ]);

        $materials = Material::orderBy('material_code')->get();
        $changeOptions = ProposalItemChangeOption::cases();

        return view('bom-proposals.edit', compact('proposal', 'materials', 'changeOptions'));
    }

    public function update(UpdateBomProposalRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if (! in_array($proposal->status, [ProposalStatus::Draft, ProposalStatus::RevisionNeeded], true)) {
            return redirect()
                ->route('bom-proposals.show', $proposal)
                ->with('error', 'Proposal tidak dapat diubah pada status saat ini.');
        }

        $validated = $request->validated();

        $this->proposalService->updateProposal($proposal, $validated, $request->user());

        if (! empty($validated['submit_after_save'])) {
            $this->proposalService->submitToReviewer($proposal, $request->user());

            return redirect()
                ->route('bom-proposals.show', $proposal)
                ->with('success', "Proposal {$proposal->proposal_code} diperbarui dan dikirim ke Reviewer.");
        }

        return redirect()
            ->route('bom-proposals.edit', $proposal)
            ->with('success', "Proposal {$proposal->proposal_code} berhasil diperbarui.");
    }

    public function submitToReviewer(WorkflowDecisionRequest $request, BomChangeProposal $proposal): RedirectResponse
    {
        if (! in_array($proposal->status, [ProposalStatus::Draft, ProposalStatus::RevisionNeeded], true)) {
            return redirect()
                ->route('bom-proposals.show', $proposal)
                ->with('error', 'Hanya proposal berstatus DRAFT atau REVISION_NEEDED yang dapat dikirim ke Reviewer.');
        }

        if (! $proposal->items()->exists()) {
            return redirect()
                ->route('bom-proposals.edit', $proposal)
                ->with('error', 'Proposal tidak memiliki item BoM. Tambahkan minimal 1 item sebelum mengirim ke Reviewer.');
        }

        $this->proposalService->submitToReviewer(
            $proposal,
            $request->user(),
            $request->validated('comment')
        );

        return redirect()
            ->route('bom-proposals.show', $proposal)
            ->with('success', "Proposal {$proposal->proposal_code} telah dikirim ke Reviewer.");
    }
}
