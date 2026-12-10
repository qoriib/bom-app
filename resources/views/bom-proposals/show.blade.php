@extends('layouts.dashboard')

@section('title', $proposal->proposal_code)
@section('page-heading', "Detail Proposal {$proposal->proposal_code}")

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <span class="fw-semibold">{{ $proposal->baseSnapshot->material->material_code }}</span>
            <span class="text-secondary">— {{ $proposal->baseSnapshot->material->material_number }}</span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reconciliations.audit-trail.export', $proposal) }}" class="btn btn-outline-secondary btn-sm">
                Audit Trail / PDF
            </a>
            @if (auth()->user()->role === \App\Enums\UserRole::Administrator && in_array($proposal->status, [\App\Enums\ProposalStatus::Draft, \App\Enums\ProposalStatus::RevisionNeeded], true))
                <a href="{{ route('bom-proposals.edit', $proposal) }}" class="btn btn-warning btn-sm">Edit Proposal</a>
            @endif
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 small">
                <div class="col-md-3">
                    <div class="text-secondary">Status</div>
                    <div class="mt-1"><x-status-badge :status="$proposal->status" /></div>
                </div>
                <div class="col-md-3">
                    <div class="text-secondary">BOM / Plant / Alt</div>
                    <div class="fw-semibold font-monospace mt-1">{{ $proposal->baseSnapshot->bom_number }} / {{ $proposal->baseSnapshot->plant }} / {{ $proposal->baseSnapshot->alt_bom }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-secondary">Target Change No</div>
                    <div class="fw-semibold font-monospace mt-1">{{ $proposal->target_change_no ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-secondary">Proposed Base Qty</div>
                    <div class="fw-semibold font-monospace mt-1">{{ number_format((float) $proposal->proposed_base_quantity, 4) }} {{ $proposal->proposed_base_uom }}</div>
                </div>
                @if ($proposal->notes)
                    <div class="col-12 border-top pt-2">
                        <div class="text-secondary">Catatan</div>
                        <div>{{ $proposal->notes }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold small">Daftar Item Proposal</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>Item</th>
                        <th>Component</th>
                        <th>ICt</th>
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
                            <td><span class="fw-semibold font-monospace">{{ $item->component->material_code }}</span> — {{ $item->bom_component_name }}</td>
                            <td class="font-monospace">{{ $item->item_category }}</td>
                            <td class="text-end font-monospace">{{ number_format((float) $item->quantity, 4) }}</td>
                            <td class="font-monospace">{{ $item->uom }}</td>
                            <td class="font-monospace">{{ $item->change_option->label() }}</td>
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
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold small">Log Perbandingan</div>
                <ul class="list-group list-group-flush small">
                    @forelse ($proposal->comparisonLogs as $log)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $log->comparison_stage->label() }} — <span class="font-monospace">Item {{ $log->item_no }} ({{ $log->field_name }})</span></div>
                                <div class="text-secondary font-monospace">{{ $log->old_value ?? '∅' }} → {{ $log->new_value ?? '∅' }}</div>
                            </div>
                            <span class="badge {{ $log->is_matched ? 'text-bg-success' : 'text-bg-warning' }}">{{ $log->comparison_remark }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-secondary py-3">Belum ada log perbandingan.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold small">Riwayat Workflow</div>
                <ul class="list-group list-group-flush small">
                    @forelse ($proposal->workflowHistories as $history)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold">{{ $history->action->label() }}</span>
                                <span class="text-secondary font-monospace">{{ $history->created_at?->format('d M Y H:i') }}</span>
                            </div>
                            <div class="text-secondary">{{ $history->actor->name }} ({{ $history->actor_role->label() }})</div>
                            @if ($history->comment)
                                <div class="mt-1 p-2 bg-light rounded">{{ $history->comment }}</div>
                            @endif
                        </li>
                    @empty
                        <li class="list-group-item text-center text-secondary py-3">Belum ada riwayat workflow.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
