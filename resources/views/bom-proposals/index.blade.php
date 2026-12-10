@extends('layouts.dashboard')

@section('title', 'Daftar Proposal BoM')
@section('page-heading', 'Proposal Perubahan BoM')

@section('content')
    {{-- Ringkasan Status --}}
    <div class="row g-2 mb-3">
        @foreach ($statuses as $status)
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('bom-proposals.index', ['status' => $status->value]) }}" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body py-2 px-3">
                            <div class="small text-secondary text-truncate">{{ $status->label() }}</div>
                            <div class="h5 mb-0 mt-1 text-dark font-monospace">{{ $statusCounts[$status->value] ?? 0 }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Filter & Tombol Aksi --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <form method="GET" action="{{ route('bom-proposals.index') }}" class="row g-2 align-items-center">
                    <div class="col-auto">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control form-control-sm"
                            placeholder="Kode Bulk/FG atau Proposal"
                        >
                    </div>
                    <div class="col-auto">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            @foreach ($statuses as $st)
                                <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-secondary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                        <a href="{{ route('bom-proposals.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>

                @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
                    <div class="d-flex gap-2">
                        <a href="{{ route('sap-snapshots.create') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-upload me-1"></i>Import Snapshot SAP
                        </a>
                        <a href="{{ route('bom-proposals.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>Buat Proposal BoM
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Tabel Daftar Proposal --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>Kode Proposal</th>
                        <th>Produk (Bulk/FG)</th>
                        <th>Change No.</th>
                        <th class="text-end">Base Qty</th>
                        <th>Status</th>
                        <th class="text-end">Items</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proposals as $proposal)
                        <tr>
                            <td>
                                <a href="{{ route('bom-proposals.show', $proposal) }}" class="fw-semibold text-decoration-none font-monospace">
                                    {{ $proposal->proposal_code }}
                                </a>
                                <div class="small text-secondary font-monospace">{{ $proposal->created_at?->format('d M Y H:i') }}</div>
                            </td>
                            <td>
                                <span class="font-monospace fw-semibold">{{ $proposal->baseSnapshot->material->material_code ?? '-' }}</span>
                                <span class="text-secondary small">({{ $proposal->baseSnapshot->material->material_number ?? '-' }})</span>
                            </td>
                            <td class="font-monospace">{{ $proposal->target_change_no ?? $proposal->baseSnapshot->header_change_no ?? '-' }}</td>
                            <td class="text-end font-monospace">{{ number_format((float) $proposal->proposed_base_quantity, 4) }} {{ $proposal->proposed_base_uom }}</td>
                            <td>
                                <x-status-badge :status="$proposal->status" />
                            </td>
                            <td class="text-end font-monospace">{{ $proposal->items_count }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('bom-proposals.show', $proposal) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye me-1"></i>Detail</a>

                                    @if (auth()->user()->role === \App\Enums\UserRole::Administrator && in_array($proposal->status, [\App\Enums\ProposalStatus::Draft, \App\Enums\ProposalStatus::RevisionNeeded], true))
                                        <a href="{{ route('bom-proposals.edit', $proposal) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
                                    @endif

                                    @if ($proposal->status === \App\Enums\ProposalStatus::SubmittedToReviewer && in_array(auth()->user()->role, [\App\Enums\UserRole::Reviewer, \App\Enums\UserRole::Administrator], true))
                                        <a href="{{ route('reviews.show', $proposal) }}" class="btn btn-outline-warning btn-sm"><i class="bi bi-clipboard-check me-1"></i>Review</a>
                                    @endif

                                    @if ($proposal->status === \App\Enums\ProposalStatus::SubmittedToApprover && in_array(auth()->user()->role, [\App\Enums\UserRole::Approver, \App\Enums\UserRole::Administrator], true))
                                        <a href="{{ route('approvals.show', $proposal) }}" class="btn btn-outline-success btn-sm"><i class="bi bi-check2-circle me-1"></i>Approve</a>
                                    @endif

                                    @if (in_array($proposal->status, [\App\Enums\ProposalStatus::Approved, \App\Enums\ProposalStatus::SapReconciliationPending, \App\Enums\ProposalStatus::SapMismatch, \App\Enums\ProposalStatus::ReadyForActivation, \App\Enums\ProposalStatus::Completed], true))
                                        <a href="{{ route('reconciliations.show', $proposal) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left-right me-1"></i>Rekonsiliasi SAP</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-3">Belum ada data proposal BoM.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination-footer :paginator="$proposals" />
    </div>
@endsection
