@extends('layouts.dashboard')

@section('title', 'Buat Proposal BoM')
@section('page-heading', 'Langkah 1–3: Input Code, Bandingkan Tabel 1 vs Tabel 2 & Submit')

@section('content')
    {{-- Langkah 1: Input Code & Description (Auto-Fill) --}}
    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold small">Langkah 1: Pilih Snapshot / Input Code Bulk atau FG</div>
        <div class="card-body">
            <form method="GET" action="{{ route('bom-proposals.create') }}" class="row g-2 align-items-end mb-2">
                <div class="col-md-4">
                    <label class="form-label small mb-1">Code (Bulk / FG)</label>
                    <input type="text" name="material_code" value="{{ request('material_code', $selectedSnapshot?->material?->material_code) }}"
                           placeholder="BLK-0001 / FG-0001" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Change No. (Opsional)</label>
                    <input type="text" name="change_no" value="{{ request('change_no', $selectedSnapshot?->header_change_no) }}"
                           placeholder="ECN-2026-001" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Description (Otomatis)</label>
                    <input type="text" value="{{ $selectedSnapshot?->material?->material_number ?? 'Tidak ditemukan' }}"
                           class="form-control form-control-sm bg-light" readonly>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary btn-sm w-100">Cari &amp; Muat</button>
                </div>
            </form>

            <form method="GET" action="{{ route('bom-proposals.create') }}" class="row g-2 align-items-end">
                <div class="col-md-10">
                    <label class="form-label small mb-1">Atau Pilih Langsung dari Daftar Snapshot SAP</label>
                    <select name="snapshot_id" class="form-select form-select-sm">
                        @foreach ($snapshots as $snap)
                            <option value="{{ $snap->id }}" @selected($selectedSnapshot?->id === $snap->id)>
                                {{ $snap->material->material_code }} — {{ $snap->material->material_number }} (BOM {{ $snap->bom_number }} | ECN: {{ $snap->header_change_no ?? '-' }} | {{ $snap->source_type->label() }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Muat Snapshot</button>
                </div>
            </form>
        </div>
    </div>

    @if (!$selectedSnapshot)
        <div class="alert alert-info">
            Snapshot BoM SAP tidak ditemukan. Silakan <a href="{{ route('sap-snapshots.create') }}" class="alert-link">import snapshot SAP</a> terlebih dahulu.
        </div>
    @else
        <form method="POST" action="{{ route('bom-proposals.store') }}">
            @csrf
            <input type="hidden" name="base_snapshot_id" value="{{ $selectedSnapshot->id }}">
            <input type="hidden" name="bom_no_doc" value="{{ old('bom_no_doc', $selectedSnapshot->bom_number) }}">
            <input type="hidden" name="product_code" value="{{ old('product_code', $selectedSnapshot->material->material_code) }}">

            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold small">Metadata Proposal &amp; Dokumen Audit Trail</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="small text-secondary">Product Code / Description</div>
                            <div class="fw-semibold">{{ $selectedSnapshot->material->material_code }} — {{ $selectedSnapshot->material->material_number }}</div>
                            <div class="small text-secondary">BOM {{ $selectedSnapshot->bom_number }} | Plant {{ $selectedSnapshot->plant }}</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Target Change No (ECN Baru)</label>
                            <input type="text" name="target_change_no" value="{{ old('target_change_no') }}" placeholder="ECN-2026-..."
                                   class="form-control form-control-sm @error('target_change_no') is-invalid @enderror">
                            @error('target_change_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Reference</label>
                            <input type="text" name="reference_code" value="{{ old('reference_code') }}" placeholder="REF-RD-..."
                                   class="form-control form-control-sm @error('reference_code') is-invalid @enderror">
                            @error('reference_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Issued Date</label>
                            <input type="date" name="issued_date" value="{{ old('issued_date', now()->toDateString()) }}"
                                   class="form-control form-control-sm @error('issued_date') is-invalid @enderror">
                            @error('issued_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Batch Size / Base Qty</label>
                            <input type="number" step="0.0001" min="0.0001" name="proposed_base_quantity" value="{{ old('proposed_base_quantity', $selectedSnapshot->base_quantity) }}"
                                   class="form-control form-control-sm @error('proposed_base_quantity') is-invalid @enderror" required>
                            @error('proposed_base_quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">UoM</label>
                            <input type="text" name="proposed_base_uom" value="{{ old('proposed_base_uom', $selectedSnapshot->base_uom) }}"
                                   class="form-control form-control-sm @error('proposed_base_uom') is-invalid @enderror" required>
                            @error('proposed_base_uom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Pack Size</label>
                            <input type="text" name="pack_size" value="{{ old('pack_size') }}" placeholder="100G / 1000 KG"
                                   class="form-control form-control-sm @error('pack_size') is-invalid @enderror">
                            @error('pack_size')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Catatan Perubahan</label>
                            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Ringkasan perubahan..."
                                   class="form-control form-control-sm @error('notes') is-invalid @enderror">
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Langkah 2: Tabel 1 (Non-Editable) vs Tabel 2 (Editable) --}}
            <div class="row g-3 mb-3">
                <div class="col-xl-5">
                    <div class="card h-100">
                        <div class="card-header bg-light fw-semibold small">Tabel 1: BoM Awal SAP (Non-Editable)</div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item</th>
                                        <th>Component</th>
                                        <th>BOM component</th>
                                        <th class="text-end">Qty</th>
                                        <th>UoM</th>
                                        <th>Combine</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selectedSnapshot->items as $item)
                                        <tr>
                                            <td class="font-monospace">{{ $item->item_no }}</td>
                                            <td class="font-monospace">{{ $item->component->material_code }}</td>
                                            <td>{{ $item->bom_component_name }}</td>
                                            <td class="text-end font-monospace">{{ number_format((float) $item->quantity, 4) }}</td>
                                            <td class="font-monospace">{{ $item->uom }}</td>
                                            <td class="text-secondary font-monospace">{{ $item->combine_key ?? "{$selectedSnapshot->material->material_code}|{$item->item_no}|{$item->component->material_code}" }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-7">
                    <div class="card h-100">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small">Tabel 2: Proposal BoM (Editable)</span>
                            <button type="button" id="add-proposal-row" class="btn btn-primary btn-sm">+ Tambah Baris</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-nowrap" id="proposal-items-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item</th>
                                        <th>Component</th>
                                        <th>ICt</th>
                                        <th>Qty</th>
                                        <th>UoM</th>
                                        <th>*Option</th>
                                        <th>Combine &amp; Remark</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="proposal-items-body">
                                    @foreach ($selectedSnapshot->items as $idx => $item)
                                        <tr data-orig-qty="{{ (float) $item->quantity }}" data-orig-uom="{{ $item->uom }}" data-orig-comp="{{ $item->component_id }}" data-orig-ict="{{ $item->item_category }}" data-header-code="{{ $selectedSnapshot->material->material_code }}">
                                            <td>
                                                <input type="hidden" name="items[{{ $idx }}][original_snapshot_item_id]" value="{{ $item->id }}">
                                                <input type="text" name="items[{{ $idx }}][item_no]" value="{{ $item->item_no }}" class="form-control form-control-sm font-monospace item-no-input" required>
                                            </td>
                                            <td>
                                                <select name="items[{{ $idx }}][component_id]" class="form-select form-select-sm comp-select" required>
                                                    @foreach ($materials as $mat)
                                                        <option value="{{ $mat->id }}" data-code="{{ $mat->material_code }}" @selected($mat->id === $item->component_id)>
                                                            {{ $mat->material_code }} — {{ $mat->material_number }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select name="items[{{ $idx }}][item_category]" class="form-select form-select-sm font-monospace ict-select">
                                                    <option value="L" @selected($item->item_category === 'L')>L</option>
                                                    <option value="N" @selected($item->item_category === 'N')>N</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" step="0.0001" name="items[{{ $idx }}][quantity]" value="{{ (float) $item->quantity }}" class="form-control form-control-sm text-end font-monospace qty-input" required>
                                            </td>
                                            <td>
                                                <input type="text" name="items[{{ $idx }}][uom]" value="{{ $item->uom }}" class="form-control form-control-sm font-monospace uom-input" required>
                                            </td>
                                            <td>
                                                <select name="items[{{ $idx }}][change_option]" class="form-select form-select-sm option-select">
                                                    @foreach ($changeOptions as $opt)
                                                        <option value="{{ $opt->value }}">{{ $opt->label() }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <span class="auto-remark badge text-bg-secondary mb-1">No Change</span>
                                                <div class="combine-preview text-secondary font-monospace mb-1" style="font-size: 0.7rem;">
                                                    {{ $item->combine_key ?? "{$selectedSnapshot->material->material_code}|{$item->item_no}|{$item->component->material_code}" }}
                                                </div>
                                                <input type="text" name="items[{{ $idx }}][item_remark]" placeholder="Catatan..." class="form-control form-control-sm">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-row">Hapus</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" name="submit_after_save" value="0" class="btn btn-outline-secondary btn-sm">
                    Simpan Draft
                </button>
                <button type="submit" name="submit_after_save" value="1" class="btn btn-primary btn-sm">
                    Langkah 3: Submit ke Reviewer
                </button>
            </div>
        </form>

        @push('scripts')
            @include('bom-proposals._editor-script', ['materials' => $materials, 'changeOptions' => $changeOptions])
        @endpush
    @endif
@endsection
