<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BILL OF MATERIAL PROPOSAL — {{ $proposal->proposal_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-white p-4">
<div class="container-fluid">
    <div class="no-print d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('reconciliations.show', $proposal) }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF</button>
    </div>

    {{-- Header Dokumen --}}
    <div class="table-responsive mb-3">
    <table class="table table-bordered align-middle mb-0 text-nowrap">
        <tr>
            <td class="text-center fw-bold" style="width: 22%;">
                LOGO PERUSAHAAN
            </td>
            <td class="text-center">
                <div class="small text-secondary">Department of Supply Chain</div>
                <div class="h5 mb-0 fw-bold">BILL OF MATERIAL PROPOSAL</div>
                <div class="small text-secondary"><span class="font-monospace">{{ $proposal->proposal_code }}</span> | Status: {{ $proposal->status->label() }}</div>
            </td>
        </tr>
    </table>
    </div>

    {{-- Metadata Dokumen --}}
    <div class="table-responsive mb-3">
    <table class="table table-bordered mb-0 text-nowrap">
        <tr>
            <th class="table-light" style="width: 15%;">BOM NO</th>
            <td class="font-monospace" style="width: 35%;">{{ $proposal->bom_no_doc ?? $proposal->baseSnapshot->bom_number }}</td>
            <th class="table-light" style="width: 15%;">Issued Date</th>
            <td class="font-monospace" style="width: 35%;">{{ ($proposal->issued_date ?? $proposal->created_at)?->format('d M Y') }}</td>
        </tr>
        <tr>
            <th class="table-light">Product Code</th>
            <td class="font-monospace">{{ $proposal->product_code ?? $proposal->baseSnapshot->material->material_code }}</td>
            <th class="table-light">Reference</th>
            <td class="font-monospace">{{ $proposal->reference_code ?? '-' }}</td>
        </tr>
        <tr>
            <th class="table-light">Product name</th>
            <td>{{ $proposal->baseSnapshot->material->material_number }}</td>
            <th class="table-light">Batch Size</th>
            <td class="font-monospace">{{ number_format((float) ($proposal->batch_size ?? $proposal->proposed_base_quantity), 4) }}</td>
        </tr>
        <tr>
            <th class="table-light">UoM</th>
            <td class="font-monospace">{{ $proposal->proposed_base_uom }}</td>
            <th class="table-light">Pack size</th>
            <td class="font-monospace">{{ $proposal->pack_size ?? '-' }}</td>
        </tr>
    </table>
    </div>

    {{-- Tabel Item BoM Proposal --}}
    <div class="table-responsive mb-2">
    <table class="table table-bordered align-middle mb-0 text-nowrap">
        <thead class="table-light">
            <tr>
                <th>Item</th>
                <th>Item Category</th>
                <th>Komponen</th>
                <th>Deskripsi Komponen</th>
                <th class="text-end">Quantity/ Batch</th>
                <th>UoM</th>
                <th>*Opsi</th>
                <th>Alt Item Group</th>
                <th>Priority</th>
                <th>Strategy</th>
                <th class="text-end">Usage Probability</th>
                <th>Remark</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($proposal->items->where('is_deleted_component', false) as $item)
                <tr class="{{ $item->change_status === \App\Enums\ProposalItemChangeStatus::Change ? 'table-warning' : '' }}">
                    <td class="font-monospace">{{ $item->item_no }}</td>
                    <td class="font-monospace">{{ $item->item_category }}</td>
                    <td class="font-monospace">{{ $item->component->material_code }}</td>
                    <td>{{ $item->bom_component_name }}</td>
                    <td class="text-end font-monospace">{{ number_format((float) $item->quantity, 4) }}</td>
                    <td class="font-monospace">{{ $item->uom }}</td>
                    <td class="fw-bold text-center font-monospace">{{ $item->option_code ?? $item->change_option->optionCode() ?? '-' }}</td>
                    <td class="font-monospace">{{ $item->alt_item_group ?? $item->item_group ?? '-' }}</td>
                    <td class="font-monospace">{{ $item->priority ?? '-' }}</td>
                    <td class="font-monospace">{{ $item->strategy ?? '-' }}</td>
                    <td class="text-end font-monospace">{{ $item->usage_probability !== null ? number_format((float) $item->usage_probability, 2).'%' : '-' }}</td>
                    <td>{{ $item->item_remark ?? $item->auto_remark }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>

    <div class="small text-secondary mb-3">
        <strong>Keterangan:</strong>
        Item Category: <code>L</code> = Stock Item, <code>N</code> = Non Stock Item |
        *Opsi: <code>A</code> = ADD, <code>D</code> = DELETE, <code>C</code> = CHANGE QTY, <code>DC</code> = DISCONTINUE, <code>R</code> = REACTIVE
    </div>

    {{-- Old Deleted Component --}}
    @php
        $deletedItems = $proposal->items->where('is_deleted_component', true);
    @endphp
    <div class="mb-3">
        <div class="fw-semibold small mb-1">Old deleted component</div>
        <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0 text-nowrap">
            <thead class="table-light">
                <tr>
                    <th>Item</th>
                    <th>Komponen</th>
                    <th>Deskripsi Komponen</th>
                    <th class="text-end">Quantity</th>
                    <th>UoM</th>
                    <th>*Opsi</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($deletedItems as $delItem)
                    <tr>
                        <td class="font-monospace">{{ $delItem->item_no }}</td>
                        <td class="font-monospace">{{ $delItem->component->material_code }}</td>
                        <td>{{ $delItem->bom_component_name }}</td>
                        <td class="text-end font-monospace">{{ number_format((float) $delItem->quantity, 4) }}</td>
                        <td class="font-monospace">{{ $delItem->uom }}</td>
                        <td class="fw-bold font-monospace">{{ $delItem->option_code ?? $delItem->change_option->optionCode() }}</td>
                        <td>{{ $delItem->item_remark ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary">Tidak ada komponen yang dihapus / discontinue.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    {{-- Blok Tanda Tangan --}}
    <div class="table-responsive">
    <table class="table table-bordered text-center mb-0 text-nowrap">
        <thead class="table-light">
            <tr>
                <th style="width: 33.3%;">Proposed by / date</th>
                <th style="width: 33.3%;">Reviewed by / date</th>
                <th style="width: 33.3%;">Approved by / date</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="py-4">
                    <div class="fw-semibold">{{ $proposal->creator->name }}</div>
                    <div class="text-secondary font-monospace">{{ $proposal->created_at?->format('d M Y H:i') }}</div>
                    <div class="mt-2 fw-bold">{{ $proposal->creator->role->label() }}</div>
                </td>
                <td class="py-4">
                    <div class="fw-semibold">{{ $proposal->reviewer?->name ?? '-' }}</div>
                    <div class="text-secondary font-monospace">{{ $proposal->reviewed_at?->format('d M Y H:i') ?? '-' }}</div>
                    <div class="mt-2 fw-bold">PP &amp; Exim Section Head</div>
                </td>
                <td class="py-4">
                    <div class="fw-semibold">{{ $proposal->approver?->name ?? '-' }}</div>
                    <div class="text-secondary font-monospace">{{ $proposal->approved_at?->format('d M Y H:i') ?? '-' }}</div>
                    <div class="mt-2 fw-bold">Head of Supply Chain</div>
                </td>
            </tr>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>
