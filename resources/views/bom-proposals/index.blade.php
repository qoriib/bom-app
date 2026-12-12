@extends('layouts.dashboard')

@section('title', 'Proposal BoM')
@section('page-heading', 'Proposal Perubahan BoM')

@section('content')
    @php
        $totalCount = collect($statusCounts)->sum();
        $inProgressCount = ($statusCounts['SUBMITTED_TO_REVIEWER'] ?? 0)
            + ($statusCounts['SUBMITTED_TO_APPROVER'] ?? 0)
            + ($statusCounts['REVISION_NEEDED'] ?? 0);
        $sapProcessCount = ($statusCounts['APPROVED'] ?? 0)
            + ($statusCounts['SAP_RECONCILIATION_PENDING'] ?? 0)
            + ($statusCounts['SAP_MISMATCH'] ?? 0)
            + ($statusCounts['READY_FOR_ACTIVATION'] ?? 0);
        $completedCount = $statusCounts['COMPLETED'] ?? 0;
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <a href="{{ route('bom-proposals.index') }}" class="text-decoration-none">
                <div class="card h-100">
                    <div class="card-body py-2 px-3">
                        <div class="small text-secondary">Total Proposal</div>
                        <div class="h5 mb-0 mt-1 text-dark font-monospace">{{ $totalCount }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('bom-proposals.index', ['status' => 'SUBMITTED_TO_REVIEWER']) }}" class="text-decoration-none">
                <div class="card h-100">
                    <div class="card-body py-2 px-3">
                        <div class="small text-secondary">Review &amp; Approval</div>
                        <div class="h5 mb-0 mt-1 text-dark font-monospace">{{ $inProgressCount }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('bom-proposals.index', ['status' => 'SAP_RECONCILIATION_PENDING']) }}" class="text-decoration-none">
                <div class="card h-100">
                    <div class="card-body py-2 px-3">
                        <div class="small text-secondary">Proses &amp; Rekonsiliasi SAP</div>
                        <div class="h5 mb-0 mt-1 text-dark font-monospace">{{ $sapProcessCount }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('bom-proposals.index', ['status' => 'COMPLETED']) }}" class="text-decoration-none">
                <div class="card h-100">
                    <div class="card-body py-2 px-3">
                        <div class="small text-secondary">Selesai</div>
                        <div class="h5 mb-0 mt-1 text-dark font-monospace">{{ $completedCount }}</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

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
                            placeholder="Kode Produk atau Proposal"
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
                        <button type="submit" class="btn btn-secondary btn-sm" title="Filter"><i class="bi bi-search"></i></button>
                        <a href="{{ route('bom-proposals.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>

                <div class="d-flex gap-2">
                    @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
                        <a href="{{ route('sap-snapshots.create') }}" class="btn btn-outline-secondary btn-sm">Import Snapshot</a>
                    @endif
                    @if (auth()->user()->role === \App\Enums\UserRole::Requester)
                        <a href="{{ route('bom-proposals.create') }}" class="btn btn-primary btn-sm">Buat Proposal</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th class="fw-medium">Proposal</th>
                        <th class="fw-medium">Produk</th>
                        <th class="fw-medium">Change No</th>
                        <th class="fw-medium text-end">Base Qty</th>
                        <th class="fw-medium">Status</th>
                        <th class="fw-medium text-end">Items</th>
                        <th class="fw-medium text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proposals as $proposal)
                        <tr>
                            <td>
                                <a href="{{ route('bom-proposals.show', $proposal) }}" class="text-decoration-none font-monospace">
                                    {{ $proposal->proposal_code }}
                                </a>
                            </td>
                            <td>
                                <span class="font-monospace">{{ $proposal->baseSnapshot->material->material_code ?? '-' }}</span>
                                — {{ $proposal->baseSnapshot->material->material_number ?? '-' }}
                            </td>
                            <td class="font-monospace">{{ $proposal->target_change_no ?? $proposal->baseSnapshot->header_change_no ?? '-' }}</td>
                            <td class="text-end font-monospace">{{ number_format((float) $proposal->proposed_base_quantity, 4) }} {{ $proposal->proposed_base_uom }}</td>
                            <td><x-status-badge :status="$proposal->status" /></td>
                            <td class="text-end font-monospace">{{ $proposal->items_count }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('bom-proposals.show', $proposal) }}" class="btn btn-outline-secondary btn-sm" title="Detail"><i class="bi bi-eye"></i></a>

                                    @if (auth()->user()->role === \App\Enums\UserRole::Requester && in_array($proposal->status, [\App\Enums\ProposalStatus::Draft, \App\Enums\ProposalStatus::RevisionNeeded], true))
                                        <a href="{{ route('bom-proposals.edit', $proposal) }}" class="btn btn-outline-primary btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    @endif

                                    @if ($proposal->status === \App\Enums\ProposalStatus::SubmittedToReviewer && auth()->user()->role === \App\Enums\UserRole::Reviewer)
                                        <a href="{{ route('reviews.show', $proposal) }}" class="btn btn-outline-warning btn-sm">Review</a>
                                    @endif

                                    @if ($proposal->status === \App\Enums\ProposalStatus::SubmittedToApprover && auth()->user()->role === \App\Enums\UserRole::Approver)
                                        <a href="{{ route('approvals.show', $proposal) }}" class="btn btn-outline-success btn-sm">Approve</a>
                                    @endif

                                    @if (auth()->user()->role === \App\Enums\UserRole::Administrator && in_array($proposal->status, [\App\Enums\ProposalStatus::Approved, \App\Enums\ProposalStatus::SapReconciliationPending, \App\Enums\ProposalStatus::SapMismatch, \App\Enums\ProposalStatus::ReadyForActivation, \App\Enums\ProposalStatus::Completed], true))
                                        <a href="{{ route('reconciliations.show', $proposal) }}" class="btn btn-outline-dark btn-sm">Rekonsiliasi</a>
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
