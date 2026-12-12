@extends('layouts.dashboard')

@section('title', "Rekonsiliasi {$proposal->proposal_code}")
@section('page-heading', "Rekonsiliasi SAP: {$proposal->proposal_code}")

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="small text-secondary">
            <span class="font-monospace fw-semibold text-dark">{{ $proposal->baseSnapshot->material->material_code }}</span>
            — {{ $proposal->baseSnapshot->material->material_number }}
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('bom-proposals.show', $proposal) }}" class="btn btn-outline-secondary btn-sm">Detail Proposal</a>
            <a href="{{ route('reconciliations.audit-trail.export', $proposal) }}" class="btn btn-outline-secondary btn-sm">Audit Trail</a>
            <a href="{{ route('reconciliations.audit-trail.export', ['proposal' => $proposal, 'format' => 'xlsx']) }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </a>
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
                    <div class="text-secondary">Change Number SAP Baru</div>
                    <div class="fw-semibold font-monospace mt-1">{{ $proposal->target_change_no ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-secondary">File BoM SAP Terbaru</div>
                    <div class="fw-semibold font-monospace mt-1 text-truncate" title="{{ $proposal->updatedSapSnapshot?->source_filename ?? 'Belum diupload' }}">
                        {{ $proposal->updatedSapSnapshot?->source_filename ?? 'Belum diupload' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $logsT1VsT2 = $proposal->comparisonLogs->where('comparison_stage', \App\Enums\ComparisonStage::ProposalVsBase);
        $logsT2VsT3 = $proposal->comparisonLogs->where('comparison_stage', \App\Enums\ComparisonStage::SapActualVsProposal);
        $matchedCount = $logsT2VsT3->where('is_matched', true)->count();
        $mismatchCount = $logsT2VsT3->where('is_matched', false)->count();
        $canUploadSap = in_array($proposal->status, [
            \App\Enums\ProposalStatus::Approved,
            \App\Enums\ProposalStatus::SapReconciliationPending,
            \App\Enums\ProposalStatus::SapMismatch,
        ], true);
    @endphp

    @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
        @if ($proposal->status === \App\Enums\ProposalStatus::Completed)
            <div class="alert alert-success mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i>
                Proses rekonsiliasi dan aktivasi untuk proposal ini telah Selesai.
            </div>
        @else
            <div class="row g-3 mb-3">
                <div class="col-lg-6">
                    <div class="card h-100 {{ $proposal->status === \App\Enums\ProposalStatus::SapMismatch ? 'border-warning' : '' }}">
                        <div class="card-header bg-white fw-semibold small">
                            {{ $proposal->status === \App\Enums\ProposalStatus::SapMismatch ? 'Upload Ulang BoM SAP (Setelah Perbaikan di SAP)' : 'Upload BoM Hasil Update SAP' }}
                        </div>
                        <div class="card-body">
                            @if ($canUploadSap)
                                @if ($proposal->status === \App\Enums\ProposalStatus::SapMismatch)
                                    <div class="alert alert-warning small py-2 mb-3">
                                        <i class="bi bi-arrow-clockwise me-1"></i>
                                        Gunakan form ini untuk mengunggah ulang file SAP setelah selisih diperbaiki di SAP.
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('reconciliations.upload-sap', $proposal) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="form-label small">Change Number Baru dari SAP</label>
                                        <input type="text" name="target_change_no" value="{{ old('target_change_no', $proposal->target_change_no) }}"
                                               placeholder="Contoh: 500000000999"
                                               class="form-control form-control-sm font-monospace @error('target_change_no') is-invalid @enderror" required>
                                        @error('target_change_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small">File Export SAP (.xlsx, .csv, .txt)</label>
                                        <input type="file" name="file" accept=".xlsx,.csv,.txt"
                                               class="form-control form-control-sm @error('file') is-invalid @enderror" required>
                                        @error('file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="bi bi-upload me-1"></i>Upload &amp; Bandingkan
                                        </button>
                                        <a href="{{ asset('templates/template-sap-bom-import.xlsx') }}" download="template-sap-bom-import.xlsx" class="btn btn-outline-success btn-sm">
                                            <i class="bi bi-file-earmark-excel me-1"></i>Template Excel
                                        </a>
                                    </div>
                                </form>
                            @else
                                <div class="alert alert-secondary small mb-0">
                                    Upload file SAP hanya tersedia saat status proposal Disetujui, Menunggu Rekonsiliasi, atau Selisih SAP.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header bg-white fw-semibold small">Keputusan Rekonsiliasi &amp; Aktivasi</div>
                        <div class="card-body d-flex flex-column gap-3">
                            @if (!$proposal->updated_sap_snapshot_id)
                                <div class="alert alert-info small mb-0">
                                    Silakan upload file BoM hasil update SAP terlebih dahulu di sebelah kiri untuk membuka hasil perbandingan dan tombol keputusan.
                                </div>
                            @elseif ($proposal->status === \App\Enums\ProposalStatus::ReadyForActivation)
                                <div class="alert alert-success small mb-0">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Hasil update SAP sudah terkonfirmasi sesuai proposal. Klik tombol di bawah untuk menyelesaikan aktivasi.
                                </div>
                                <form method="POST" action="{{ route('reconciliations.send-to-activation', $proposal) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        Kirim ke Activation
                                    </button>
                                </form>
                            @else
                                <div class="d-flex flex-wrap gap-2 small">
                                    <span class="badge text-bg-success font-monospace">Sesuai: {{ $matchedCount }}</span>
                                    <span class="badge text-bg-danger font-monospace">Selisih: {{ $mismatchCount }}</span>
                                </div>

                                @if ($mismatchCount > 0)
                                    <div class="alert alert-warning small mb-0">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        Masih terdapat {{ $mismatchCount }} item selisih. Periksa tabel perbandingan di bawah, perbaiki data di SAP, lalu unggah ulang file SAP terbaru pada form Upload Ulang BoM SAP di sebelah kiri.
                                    </div>
                                @else
                                    <div class="alert alert-success small mb-0">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Seluruh item (<strong>{{ $matchedCount }}</strong>) sudah sesuai dengan proposal. Anda dapat menandai sesuai untuk masuk ke tahap Aktivasi.
                                    </div>
                                @endif

                                <div class="d-flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('reconciliations.compare', $proposal) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-arrow-repeat me-1"></i>Bandingkan Ulang
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('reconciliations.mark-matched', $proposal) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" @disabled($mismatchCount > 0)>
                                            <i class="bi bi-check2-circle me-1"></i>Tandai Sesuai
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <div class="card mb-3">
        <div class="card-header bg-white fw-semibold small">Perbandingan BoM Awal vs Proposal</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th class="fw-medium">Item</th>
                        <th class="fw-medium">Komponen</th>
                        <th class="fw-medium">Field</th>
                        <th class="fw-medium">BoM Awal SAP</th>
                        <th class="fw-medium">Proposal</th>
                        <th class="fw-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logsT1VsT2 as $log)
                        <tr>
                            <td class="font-monospace">{{ $log->item_no ?? '-' }}</td>
                            <td>
                                @if ($log->component)
                                    <span class="font-monospace">{{ $log->component->material_code }}</span> — {{ $log->component->material_number }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $log->readableFieldName() }}</td>
                            <td class="{{ in_array($log->field_name, ['quantity', 'uom', 'component_id'], true) ? 'font-monospace' : '' }}">{{ $log->formatValue($log->old_value) }}</td>
                            <td class="{{ in_array($log->field_name, ['quantity', 'uom', 'component_id'], true) ? 'font-monospace' : '' }}">{{ $log->formatValue($log->new_value) }}</td>
                            <td><span class="badge text-bg-warning">Berubah</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-3">Tidak ada selisih antara BoM Awal dan Proposal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white fw-semibold small">Perbandingan Proposal vs Hasil Update SAP</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th class="fw-medium">Item</th>
                        <th class="fw-medium">Komponen</th>
                        <th class="fw-medium">Field</th>
                        <th class="fw-medium">Proposal</th>
                        <th class="fw-medium">SAP Aktual</th>
                        <th class="fw-medium">Hasil</th>
                        <th class="fw-medium">Tindakan di SAP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logsT2VsT3->sortBy('is_matched') as $log)
                        <tr class="{{ !$log->is_matched ? 'table-danger' : '' }}">
                            <td class="font-monospace">{{ $log->item_no ?? '-' }}</td>
                            <td>
                                @if ($log->component)
                                    <span class="font-monospace">{{ $log->component->material_code }}</span> — {{ $log->component->material_number }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $log->readableFieldName() }}</td>
                            <td class="{{ in_array($log->field_name, ['quantity', 'uom', 'component_id'], true) ? 'font-monospace' : '' }}">{{ $log->formatValue($log->old_value) }}</td>
                            <td class="{{ in_array($log->field_name, ['quantity', 'uom', 'component_id'], true) ? 'font-monospace' : '' }}">{{ $log->formatValue($log->new_value) }}</td>
                            <td>
                                <span class="badge {{ $log->is_matched ? 'text-bg-success' : 'text-bg-danger' }}">
                                    {{ $log->is_matched ? 'Sesuai' : 'Selisih' }}
                                </span>
                            </td>
                            <td class="{{ !$log->is_matched ? 'fw-semibold text-danger' : 'text-secondary' }}">
                                {{ $log->recommendedAction() }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-3">Belum ada hasil perbandingan SAP.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
