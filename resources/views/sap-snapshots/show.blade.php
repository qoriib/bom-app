@extends('layouts.dashboard')

@section('title', "Snapshot {$snapshot->material->material_code}")
@section('page-heading', "Snapshot BoM: {$snapshot->material->material_code}")

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="small text-secondary">
            {{ $snapshot->material->material_number }} | BOM {{ $snapshot->bom_number }} | Change No: {{ $snapshot->header_change_no ?? '-' }}
        </div>
        @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
            <a href="{{ route('bom-proposals.create', ['snapshot_id' => $snapshot->id]) }}" class="btn btn-primary btn-sm">
                + Buat Proposal dari Snapshot Ini
            </a>
        @endif
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 small">
                <div class="col-md-3"><div class="text-secondary">Plant / Usage</div><div class="fw-semibold">{{ $snapshot->plant }} / {{ $snapshot->bom_usage }}</div></div>
                <div class="col-md-3"><div class="text-secondary">BOM / AltBOM</div><div class="fw-semibold">{{ $snapshot->bom_number }} / {{ $snapshot->alt_bom }}</div></div>
                <div class="col-md-3"><div class="text-secondary">Base Qty</div><div class="fw-semibold">{{ number_format((float) $snapshot->base_quantity, 4) }} {{ $snapshot->base_uom }}</div></div>
                <div class="col-md-3"><div class="text-secondary">Source Type</div><div class="fw-semibold">{{ $snapshot->source_type->label() }}</div></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>Item</th>
                        <th>Component</th>
                        <th>ICt</th>
                        <th class="text-end">Quantity</th>
                        <th>UoM</th>
                        <th>StLoc</th>
                        <th>Change No</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($snapshot->items as $item)
                        <tr>
                            <td class="font-monospace">{{ $item->item_no }}</td>
                            <td><span class="fw-semibold font-monospace">{{ $item->component->material_code }}</span> — {{ $item->bom_component_name }}</td>
                            <td class="font-monospace">{{ $item->item_category }}</td>
                            <td class="text-end font-monospace">{{ number_format((float) $item->quantity, 4) }}</td>
                            <td class="font-monospace">{{ $item->uom }}</td>
                            <td class="font-monospace">{{ $item->storage_location ?? '-' }}</td>
                            <td class="font-monospace">{{ $item->item_change_no ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
