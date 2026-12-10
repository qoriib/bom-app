@extends('layouts.dashboard')

@section('title', 'SAP BoM Snapshots')
@section('page-heading', 'Snapshot BoM dari SAP')

@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
                <form method="GET" action="{{ route('sap-snapshots.lookup') }}" class="row g-2 align-items-end">
                    <div class="col-auto">
                        <label class="form-label small mb-1">Kode Bulk / FG</label>
                        <input type="text" name="material_code" value="{{ request('material_code') }}" placeholder="BLK-0001 / FG-0001" class="form-control form-control-sm">
                    </div>
                    <div class="col-auto">
                        <label class="form-label small mb-1">Change Number</label>
                        <input type="text" name="change_no" value="{{ request('change_no') }}" placeholder="ECN-2026-001" class="form-control form-control-sm">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-secondary btn-sm"><i class="bi bi-search me-1"></i>Lookup BoM</button>
                        <a href="{{ route('sap-snapshots.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>

                @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
                    <a href="{{ route('sap-snapshots.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-upload me-1"></i>Import Snapshot SAP</a>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>Material</th>
                        <th>Plant / BOM / Alt</th>
                        <th>Change No</th>
                        <th class="text-end">Base Qty</th>
                        <th>Source</th>
                        <th class="text-end">Items</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($snapshots as $snapshot)
                        <tr>
                            <td>
                                <div class="fw-semibold font-monospace">{{ $snapshot->material->material_code }}</div>
                                <div class="text-secondary">{{ $snapshot->material->material_number }}</div>
                            </td>
                            <td class="font-monospace">{{ $snapshot->plant }} / {{ $snapshot->bom_number }} / Alt {{ $snapshot->alt_bom }}</td>
                            <td class="font-monospace">{{ $snapshot->header_change_no ?? '-' }}</td>
                            <td class="text-end font-monospace">{{ number_format((float) $snapshot->base_quantity, 4) }} {{ $snapshot->base_uom }}</td>
                            <td><span class="badge text-bg-secondary">{{ $snapshot->source_type->label() }}</span></td>
                            <td class="text-end font-monospace">{{ $snapshot->items_count }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('sap-snapshots.show', $snapshot) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye me-1"></i>Preview</a>
                                    @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
                                        <a href="{{ route('bom-proposals.create', ['snapshot_id' => $snapshot->id]) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Buat Proposal</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-3">Belum ada snapshot BoM SAP.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination-footer :paginator="$snapshots" />
    </div>
@endsection
