@extends('layouts.dashboard')

@section('title', "Rekonsiliasi {$proposal->proposal_code}")
@section('page-heading', "Langkah 4–7: Upload Tabel 3 (SAP) & Rekonsiliasi {$proposal->proposal_code}")

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="small text-secondary">
            {{ $proposal->baseSnapshot->material->material_code }} — {{ $proposal->baseSnapshot->material->material_number }}
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reconciliations.audit-trail.export', $proposal) }}" class="btn btn-outline-secondary btn-sm">Langkah 7: Audit Trail / PDF</a>
            <a href="{{ route('reconciliations.audit-trail.export', ['proposal' => $proposal, 'format' => 'csv']) }}" class="btn btn-outline-secondary btn-sm">Export CSV</a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 small">
                <div class="col-md-4">
                    <div class="text-secondary">Status Saat Ini</div>
                    <div class="mt-1"><x-status-badge :status="$proposal->status" /></div>
                </div>
                <div class="col-md-4">
                    <div class="text-secondary">Target Change No (Langkah 4)</div>
                    <div class="fw-semibold mt-1">{{ $proposal->target_change_no ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-secondary">Tabel 3 (Download SAP Terbaru)</div>
                    <div class="fw-semibold mt-1">{{ $proposal->updatedSapSnapshot?->source_filename ?? 'Belum diupload' }}</div>
                </div>
            </div>
        </div>
    </div>

    @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
        <div class="row g-3 mb-3">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header bg-white fw-semibold small">Langkah 5: Upload Tabel 3 (BoM Hasil Update SAP)</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('reconciliations.upload-sap', $proposal) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small">Change Number Baru dari SAP</label>
                                <input type="text" name="target_change_no" value="{{ old('target_change_no', $proposal->target_change_no) }}"
                                       class="form-control form-control-sm @error('target_change_no') is-invalid @enderror" required>
                                @error('target_change_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">File Export SAP (.csv, .txt, .xlsx)</label>
                                <input type="file" name="file" accept=".csv,.txt,.xlsx"
                                       class="form-control form-control-sm @error('file') is-invalid @enderror" required>
                                @error('file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-upload me-1"></i>Upload Tabel 3 &amp; Bandingkan Otomatis</button>
                                <a href="{{ route('sap-snapshots.template', ['proposal_id' => $proposal->id]) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-download me-1"></i>Download Template CSV
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header bg-white fw-semibold small">Langkah 6: Keputusan Rekonsiliasi &amp; Aktivasi</div>
                    <div class="card-body d-flex flex-column gap-3">
                        <div class="d-flex flex-wrap gap-2">
                            @if ($proposal->updated_sap_snapshot_id)
                                <form method="POST" action="{{ route('reconciliations.compare', $proposal) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">Jalankan Ulang Perbandingan</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('reconciliations.mark-matched', $proposal) }}">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Hasil Sesuai Proposal (Ready for Activation)</button>
                            </form>

                            @if ($proposal->status === \App\Enums\ProposalStatus::ReadyForActivation)
                                <form method="POST" action="{{ route('reconciliations.send-to-activation', $proposal) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Kirim Task ke Activation (Completed)</button>
                                </form>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('reconciliations.mark-mismatch', $proposal) }}" class="border-top pt-3">
                            @csrf
                            <label class="form-label small text-danger fw-semibold">Tandai Tidak Sesuai (Perbaiki di SAP)</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="comment" value="{{ old('comment') }}" required minlength="5"
                                       placeholder="Jelaskan selisih yang perlu diperbaiki di SAP..."
                                       class="form-control @error('comment') is-invalid @enderror">
                                <button type="submit" class="btn btn-danger">Mark Mismatch</button>
                                @error('comment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Langkah 6: Perbandingan Tabel 1 vs Tabel 2 dan Tabel 2 vs Tabel 3 --}}
    @php
        $logsT1VsT2 = $proposal->comparisonLogs->where('comparison_stage', \App\Enums\ComparisonStage::ProposalVsBase);
        $logsT2VsT3 = $proposal->comparisonLogs->where('comparison_stage', \App\Enums\ComparisonStage::SapActualVsProposal);
    @endphp

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold small">Perbandingan Tabel 1 vs Tabel 2 (Usulan Perubahan)</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Field</th>
                                <th>Tabel 1 (Awal)</th>
                                <th>Tabel 2 (Proposal)</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logsT1VsT2 as $log)
                                <tr>
                                    <td class="font-monospace">{{ $log->item_no ?? '-' }}</td>
                                    <td class="font-monospace">{{ $log->field_name }}</td>
                                    <td class="font-monospace">{{ $log->old_value ?? '∅' }}</td>
                                    <td class="font-monospace">{{ $log->new_value ?? '∅' }}</td>
                                    <td><span class="badge text-bg-warning">{{ $log->comparison_remark }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-3">Tidak ada selisih Tabel 1 vs Tabel 2.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold small">Perbandingan Tabel 2 vs Tabel 3 (Proposal vs SAP Aktual)</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Field</th>
                                <th>Tabel 2 (Proposal)</th>
                                <th>Tabel 3 (SAP)</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logsT2VsT3 as $log)
                                <tr>
                                    <td class="font-monospace">{{ $log->item_no ?? '-' }}</td>
                                    <td class="font-monospace">{{ $log->field_name }}</td>
                                    <td class="font-monospace">{{ $log->old_value ?? '∅' }}</td>
                                    <td class="font-monospace">{{ $log->new_value ?? '∅' }}</td>
                                    <td>
                                        <span class="badge {{ $log->is_matched ? 'text-bg-success' : 'text-bg-danger' }}">
                                            {{ $log->comparison_remark }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada hasil perbandingan Tabel 3.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
