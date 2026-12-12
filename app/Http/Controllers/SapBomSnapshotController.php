<?php

namespace App\Http\Controllers;

use App\Enums\SapSourceType;
use App\Http\Requests\StoreSapBomSnapshotRequest;
use App\Models\BomChangeProposal;
use App\Models\SapBomSnapshot;
use App\Services\SapBomImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SapBomSnapshotController extends Controller
{
    public function __construct(
        private readonly SapBomImportService $importService
    ) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'material_code' => ['nullable', 'string', 'max:64'],
            'change_no' => ['nullable', 'string', 'max:50'],
            'source_type' => ['nullable', Rule::enum(SapSourceType::class)],
        ]);

        $query = SapBomSnapshot::with(['material', 'uploader'])
            ->withCount('items')
            ->latest();

        if (! empty($validated['material_code'])) {
            $code = $validated['material_code'];
            $query->whereHas('material', fn ($q) => $q->where('material_code', 'like', "%{$code}%"));
        }

        if (! empty($validated['change_no'])) {
            $changeNo = $validated['change_no'];
            $query->where('header_change_no', 'like', "%{$changeNo}%");
        }

        if (! empty($validated['source_type'])) {
            $query->where('source_type', $validated['source_type']);
        }

        $snapshots = $query->paginate(15)->withQueryString();

        return view('sap-snapshots.index', compact('snapshots'));
    }

    public function create(): View
    {
        $sourceTypes = SapSourceType::cases();

        return view('sap-snapshots.create', compact('sourceTypes'));
    }

    public function downloadTemplate(Request $request): BinaryFileResponse|StreamedResponse
    {
        $validated = $request->validate([
            'proposal_id' => ['nullable', 'integer', 'exists:bom_change_proposals,id'],
        ]);

        if (empty($validated['proposal_id'])) {
            return response()->download(
                public_path('templates/template-sap-bom-import.xlsx'),
                'template-sap-bom-import.xlsx'
            );
        }

        $proposal = BomChangeProposal::with(['baseSnapshot.material', 'items.component'])->find($validated['proposal_id']);
        $filename = "template-sap-bom-{$proposal->proposal_code}.csv";

        return response()->streamDownload(function () use ($proposal): void {
            $out = fopen('php://output', 'wb');
            if ($out === false) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Material',
                'Material Number',
                'Plnt',
                'BOM Usg',
                'BOM',
                'AltBOM',
                'BOM St.',
                'Base quantity',
                'UoM',
                'Change No.',
                'Item',
                'Item ID',
                'Component',
                'BOM component',
                'ICt',
                'BOMcat',
                'Quantity',
                'Item UoM',
                'StLoc',
                'UsagePr',
            ]);

            if ($proposal) {
                $snap = $proposal->baseSnapshot;
                foreach ($proposal->items->where('is_deleted_component', false) as $item) {
                    fputcsv($out, [
                        $snap->material->material_code,
                        $snap->material->material_number,
                        $snap->plant,
                        $snap->bom_usage,
                        $snap->bom_number,
                        $snap->alt_bom,
                        $snap->bom_status,
                        $proposal->proposed_base_quantity,
                        $proposal->proposed_base_uom,
                        $proposal->target_change_no ?? $snap->header_change_no ?? 'ECN-2026-NEW',
                        $item->item_no,
                        $item->item_id_code ?? 'A11',
                        $item->component->material_code,
                        $item->bom_component_name,
                        $item->item_category,
                        'M',
                        $item->quantity,
                        $item->uom,
                        $item->storage_location ?? 'SL01',
                        $item->usage_probability ?? '100.00',
                    ]);
                }
            } else {
                fputcsv($out, [
                    'BLK-0001',
                    'Bulk Formula Cream A',
                    '0100',
                    '1',
                    '00000001',
                    '1',
                    '1',
                    '1000.0000',
                    'KG',
                    'ECN-2026-001',
                    '0010',
                    'A11',
                    'MAT-0101',
                    'Active Base Emulsion',
                    'L',
                    'M',
                    '250.0000',
                    'KG',
                    'SL01',
                    '100.00',
                ]);
                fputcsv($out, [
                    'BLK-0001',
                    'Bulk Formula Cream A',
                    '0100',
                    '1',
                    '00000001',
                    '1',
                    '1',
                    '1000.0000',
                    'KG',
                    'ECN-2026-001',
                    '0020',
                    'A12',
                    'MAT-0102',
                    'Non-Ionic Emulsifier',
                    'L',
                    'M',
                    '50.0000',
                    'KG',
                    'SL01',
                    '100.00',
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function store(StoreSapBomSnapshotRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $snapshot = $this->importService->importFromFile(
            $request->file('file'),
            SapSourceType::from($validated['source_type']),
            $request->user(),
            $validated['header_change_no'] ?? null
        );

        return redirect()
            ->route('sap-snapshots.show', $snapshot)
            ->with('success', "Snapshot BoM {$snapshot->material->material_code} berhasil diimport ({$snapshot->items->count()} item).");
    }

    public function show(SapBomSnapshot $snapshot): View
    {
        $snapshot->load(['material', 'uploader', 'items.component']);

        return view('sap-snapshots.show', compact('snapshot'));
    }

    public function lookup(Request $request): View|JsonResponse
    {
        $validated = $request->validate([
            'material_code' => ['nullable', 'string', 'max:64'],
            'change_no' => ['nullable', 'string', 'max:50'],
        ]);

        $materialCode = trim((string) ($validated['material_code'] ?? ''));
        $changeNo = trim((string) ($validated['change_no'] ?? ''));

        $snapshots = collect();
        if ($materialCode !== '' || $changeNo !== '') {
            $snapshots = SapBomSnapshot::with(['material', 'items.component'])
                ->when($materialCode !== '', function ($q) use ($materialCode): void {
                    $q->whereHas('material', fn ($mq) => $mq->where('material_code', 'like', "%{$materialCode}%")
                        ->orWhere('material_number', 'like', "%{$materialCode}%"));
                })
                ->when($changeNo !== '', function ($q) use ($changeNo): void {
                    $q->where('header_change_no', 'like', "%{$changeNo}%");
                })
                ->latest()
                ->get();
        }

        if ($request->expectsJson()) {
            return response()->json($snapshots);
        }

        return view('sap-snapshots.index', [
            'snapshots' => SapBomSnapshot::with(['material', 'uploader'])
                ->withCount('items')
                ->when($materialCode !== '', function ($q) use ($materialCode): void {
                    $q->whereHas('material', fn ($mq) => $mq->where('material_code', 'like', "%{$materialCode}%")
                        ->orWhere('material_number', 'like', "%{$materialCode}%"));
                })
                ->when($changeNo !== '', fn ($q) => $q->where('header_change_no', 'like', "%{$changeNo}%"))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'lookupResults' => $snapshots,
        ]);
    }
}
