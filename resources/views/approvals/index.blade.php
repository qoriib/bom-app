@extends('layouts.dashboard')

@section('title', 'Approval Proposal BoM')
@section('page-heading', 'Approval Proposal BoM')

@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th class="fw-medium">Proposal</th>
                        <th class="fw-medium">Produk</th>
                        <th class="fw-medium">Diulas oleh</th>
                        <th class="fw-medium text-end">Items</th>
                        <th class="fw-medium text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proposals as $proposal)
                        <tr>
                            <td class="font-monospace">{{ $proposal->proposal_code }}</td>
                            <td>{{ $proposal->baseSnapshot->material->material_number }}</td>
                            <td>{{ $proposal->reviewer?->name ?? '-' }}</td>
                            <td class="text-end font-monospace">{{ $proposal->items_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('approvals.show', $proposal) }}" class="btn btn-success btn-sm">Proses</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-3">Tidak ada proposal menunggu approval.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination-footer :paginator="$proposals" />
    </div>
@endsection
