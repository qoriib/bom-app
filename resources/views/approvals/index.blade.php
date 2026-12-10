@extends('layouts.dashboard')

@section('title', 'Antrean Approver')
@section('page-heading', 'Antrean Approval (Head of SC)')

@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>Proposal</th>
                        <th>Produk</th>
                        <th>Reviewer</th>
                        <th class="text-end">Items</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proposals as $proposal)
                        <tr>
                            <td class="fw-semibold font-monospace">{{ $proposal->proposal_code }}</td>
                            <td><span class="font-monospace fw-semibold">{{ $proposal->baseSnapshot->material->material_code }}</span> — {{ $proposal->baseSnapshot->material->material_number }}</td>
                            <td>{{ $proposal->reviewer?->name ?? '-' }}</td>
                            <td class="text-end font-monospace">{{ $proposal->items_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('approvals.show', $proposal) }}" class="btn btn-success btn-sm">Proses Approval</a>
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
