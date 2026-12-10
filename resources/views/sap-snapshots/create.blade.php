@extends('layouts.dashboard')

@section('title', 'Import Snapshot SAP')
@section('page-heading', 'Import Snapshot BoM dari SAP')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="card-body">
            <form method="POST" action="{{ route('sap-snapshots.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tipe Snapshot</label>
                    <select name="source_type" class="form-select form-select-sm @error('source_type') is-invalid @enderror" required>
                        @foreach ($sourceTypes as $type)
                            <option value="{{ $type->value }}" @selected(old('source_type') === $type->value)>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                    @error('source_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Header Change Number (Opsional Override)</label>
                    <input type="text" name="header_change_no" value="{{ old('header_change_no') }}" placeholder="ECN-2026-001"
                           class="form-control form-control-sm @error('header_change_no') is-invalid @enderror">
                    @error('header_change_no')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">File Export SAP (.csv, .txt, .xlsx)</label>
                    <input type="file" name="file" accept=".csv,.txt,.xlsx"
                           class="form-control form-control-sm @error('file') is-invalid @enderror" required>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Kolom yang didukung: <code>Material</code>, <code>Material Number</code>, <code>Plnt</code>, <code>BOM</code>, <code>AltBOM</code>, <code>Base quantity</code>, <code>UoM</code>, <code>Change No.</code>, <code>Item</code>, <code>Component</code>, <code>BOM component</code>, <code>ICt</code>, <code>Quantity</code>, <code>Item UoM</code>.
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center gap-2">
                    <a href="{{ route('sap-snapshots.template') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-download me-1"></i>Download Template CSV
                    </a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('sap-snapshots.index') }}" class="btn btn-outline-secondary btn-sm">Batal</a>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-upload me-1"></i>Import Snapshot</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
