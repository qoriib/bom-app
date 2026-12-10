@extends('layouts.dashboard')

@section('title', "Review {$proposal->proposal_code}")
@section('page-heading', "Review Proposal {$proposal->proposal_code}")

@section('content')
    <div class="mb-2 small text-secondary">
        {{ $proposal->baseSnapshot->material->material_code }} — {{ $proposal->baseSnapshot->material->material_number }}
    </div>

    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold small">Ringkasan Perubahan Item</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>Item</th>
                        <th>Component</th>
                        <th class="text-end">Qty</th>
                        <th>UoM</th>
                        <th>Opsi</th>
                        <th>Status</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($proposal->items as $item)
                        <tr class="{{ $item->change_status === \App\Enums\ProposalItemChangeStatus::Change ? 'table-warning' : '' }}">
                            <td class="font-monospace">{{ $item->item_no }}</td>
                            <td><span class="font-monospace fw-semibold">{{ $item->component->material_code }}</span> — {{ $item->bom_component_name }}</td>
                            <td class="text-end font-monospace">{{ number_format((float) $item->quantity, 4) }}</td>
                            <td class="font-monospace">{{ $item->uom }}</td>
                            <td>{{ $item->change_option->label() }}</td>
                            <td>
                                <span class="badge {{ $item->change_status === \App\Enums\ProposalItemChangeStatus::Change ? 'text-bg-warning' : 'text-bg-secondary' }}">
                                    {{ $item->change_status->label() }}
                                </span>
                            </td>
                            <td>{{ $item->item_remark ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-success h-100">
                <div class="card-body">
                    <h6 class="card-title text-success">Setujui Review (Lanjut ke Approver)</h6>
                    <form method="POST" action="{{ route('reviews.approve', $proposal) }}">
                        @csrf
                        <div class="mb-3">
                            <textarea name="comment" rows="2" placeholder="Catatan review (opsional)..."
                                      class="form-control form-control-sm @error('comment') is-invalid @enderror">{{ old('comment') }}</textarea>
                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-success btn-sm">Setuju &amp; Teruskan ke Approver</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-danger h-100">
                <div class="card-body">
                    <h6 class="card-title text-danger">Kembalikan untuk Revisi</h6>
                    <form method="POST" action="{{ route('reviews.reject', $proposal) }}">
                        @csrf
                        <div class="mb-3">
                            <textarea name="comment" rows="2" required minlength="5" placeholder="Alasan revisi wajib diisi (min. 5 karakter)..."
                                      class="form-control form-control-sm @error('comment') is-invalid @enderror">{{ old('comment') }}</textarea>
                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm">Minta Revisi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
