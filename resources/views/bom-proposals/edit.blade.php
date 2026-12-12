@extends('layouts.dashboard')

@section('title', "Edit {$proposal->proposal_code}")
@section('page-heading', "Edit Proposal {$proposal->proposal_code}")

@section('content')
    @if ($proposal->status === \App\Enums\ProposalStatus::RevisionNeeded)
        @php
            $latestRejection = $proposal->workflowHistories
                ->whereIn('action', [\App\Enums\WorkflowAction::ReviewReject, \App\Enums\WorkflowAction::ApproveReject])
                ->sortByDesc('created_at')
                ->first();
        @endphp
        @if ($latestRejection)
            <div class="alert alert-danger mb-3" role="alert">
                <div class="small fw-semibold mb-1">Catatan Revisi</div>
                <div class="mb-1">{{ $latestRejection->comment }}</div>
                <div class="small text-secondary">
                    Oleh {{ $latestRejection->actor->name }} ({{ $latestRejection->actor_role->label() }})
                    pada <span class="font-monospace">{{ $latestRejection->created_at?->format('d M Y H:i') }}</span>
                </div>
            </div>
        @endif
    @endif

    <form method="POST" action="{{ route('bom-proposals.update', $proposal) }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="bom_no_doc" value="{{ old('bom_no_doc', $proposal->bom_no_doc ?? $proposal->baseSnapshot->bom_number) }}">
        <input type="hidden" name="product_code" value="{{ old('product_code', $proposal->product_code ?? $proposal->baseSnapshot->material->material_code) }}">

        <div class="card mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold small">Informasi Proposal</span>
                <x-status-badge :status="$proposal->status" />
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="small text-secondary">Produk</div>
                        <div class="fw-semibold text-truncate" title="{{ $proposal->baseSnapshot->material->material_code }} — {{ $proposal->baseSnapshot->material->material_number }}">
                            <span class="font-monospace">{{ $proposal->baseSnapshot->material->material_code }}</span> — {{ $proposal->baseSnapshot->material->material_number }}
                        </div>
                        <div class="small text-secondary font-monospace text-truncate" title="BOM {{ $proposal->baseSnapshot->bom_number }} | Plant {{ $proposal->baseSnapshot->plant }}">
                            BOM {{ $proposal->baseSnapshot->bom_number }} | Plant {{ $proposal->baseSnapshot->plant }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Target Change No</label>
                        <input type="text" name="target_change_no" value="{{ old('target_change_no', $proposal->target_change_no) }}"
                               class="form-control form-control-sm @error('target_change_no') is-invalid @enderror">
                        @error('target_change_no')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Reference</label>
                        <input type="text" name="reference_code" value="{{ old('reference_code', $proposal->reference_code) }}"
                               class="form-control form-control-sm @error('reference_code') is-invalid @enderror">
                        @error('reference_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Issued Date</label>
                        <input type="date" name="issued_date" value="{{ old('issued_date', $proposal->issued_date?->format('Y-m-d')) }}"
                               class="form-control form-control-sm @error('issued_date') is-invalid @enderror">
                        @error('issued_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Batch Size / Base Qty</label>
                        <input type="number" step="0.0001" min="0.0001" name="proposed_base_quantity" value="{{ old('proposed_base_quantity', $proposal->proposed_base_quantity) }}"
                               class="form-control form-control-sm @error('proposed_base_quantity') is-invalid @enderror" required>
                        @error('proposed_base_quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">UoM</label>
                        <input type="text" name="proposed_base_uom" value="{{ old('proposed_base_uom', $proposal->proposed_base_uom) }}"
                               class="form-control form-control-sm @error('proposed_base_uom') is-invalid @enderror" required>
                        @error('proposed_base_uom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Pack Size</label>
                        <input type="text" name="pack_size" value="{{ old('pack_size', $proposal->pack_size) }}"
                               class="form-control form-control-sm @error('pack_size') is-invalid @enderror">
                        @error('pack_size')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Catatan</label>
                        <input type="text" name="notes" value="{{ old('notes', $proposal->notes) }}"
                               class="form-control form-control-sm @error('notes') is-invalid @enderror">
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-light fw-semibold small">BoM Awal SAP</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-medium">Item</th>
                            <th class="fw-medium">Komponen</th>
                            <th class="fw-medium text-end">Qty</th>
                            <th class="fw-medium">UoM</th>
                            <th class="fw-medium">Combine</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($proposal->baseSnapshot->items as $item)
                            <tr>
                                <td class="font-monospace">{{ $item->item_no }}</td>
                                <td><span class="font-monospace">{{ $item->component->material_code }}</span> — {{ $item->bom_component_name }}</td>
                                <td class="text-end font-monospace">{{ number_format((float) $item->quantity, 4) }}</td>
                                <td class="font-monospace">{{ $item->uom }}</td>
                                <td class="text-secondary font-monospace">{{ $item->combine_key ?? "{$proposal->baseSnapshot->material->material_code}|{$item->item_no}|{$item->component->material_code}" }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold small">Proposal BoM</span>
                <button type="button" id="add-proposal-row" class="btn btn-primary btn-sm">Tambah Baris</button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0 text-nowrap" id="proposal-items-table">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-medium" style="min-width: 90px;">Item</th>
                            <th class="fw-medium" style="min-width: 260px;">Komponen</th>
                            <th class="fw-medium" style="min-width: 80px;">ICt</th>
                            <th class="fw-medium text-end" style="min-width: 130px;">Qty</th>
                            <th class="fw-medium" style="min-width: 90px;">UoM</th>
                            <th class="fw-medium" style="min-width: 180px;">Opsi</th>
                            <th class="fw-medium" style="min-width: 220px;">Remark</th>
                            <th class="fw-medium text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="proposal-items-body">
                        @foreach ($proposal->items as $idx => $item)
                            @php $orig = $item->originalSnapshotItem; @endphp
                            <tr data-orig-qty="{{ $orig ? (float) $orig->quantity : '' }}" data-orig-uom="{{ $orig?->uom ?? '' }}" data-orig-comp="{{ $orig?->component_id ?? '' }}" data-orig-ict="{{ $orig?->item_category ?? '' }}" data-header-code="{{ $proposal->baseSnapshot->material->material_code }}">
                                <td>
                                    <input type="hidden" name="items[{{ $idx }}][original_snapshot_item_id]" value="{{ $item->original_snapshot_item_id }}">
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
                                            <option value="{{ $opt->value }}" @selected($item->change_option === $opt)>{{ $opt->label() }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="auto-remark badge {{ $item->change_status === \App\Enums\ProposalItemChangeStatus::Change ? 'text-bg-warning' : 'text-bg-secondary' }}">
                                            {{ $item->change_status->label() }}
                                        </span>
                                        <input type="text" name="items[{{ $idx }}][item_remark]" value="{{ $item->item_remark }}" placeholder="Catatan..." class="form-control form-control-sm">
                                    </div>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="submit" name="submit_after_save" value="0" class="btn btn-outline-secondary btn-sm">Simpan Perubahan</button>
            <button type="submit" name="submit_after_save" value="1" class="btn btn-primary btn-sm">Kirim ke Reviewer</button>
        </div>
    </form>

    @push('scripts')
        @include('bom-proposals._editor-script', ['materials' => $materials, 'changeOptions' => $changeOptions])
    @endpush
@endsection
