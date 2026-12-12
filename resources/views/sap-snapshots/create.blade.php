@extends('layouts.dashboard')

@section('title', 'Import Snapshot SAP')
@section('page-heading', 'Import Snapshot BoM dari SAP')

@section('content')
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold small">Form Upload Snapshot SAP</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('sap-snapshots.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tipe Snapshot</label>
                            <select name="source_type" class="form-select form-select-sm @error('source_type') is-invalid @enderror" required>
                                @foreach ($sourceTypes as $type)
                                    <option value="{{ $type->value }}" @selected(old('source_type') === $type->value)>{{ $type->label() }}</option>
                                @endforeach
                            </select>
                            @error('source_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Header Change Number (Opsional)</label>
                            <input type="text" name="header_change_no" value="{{ old('header_change_no') }}" placeholder="ECN-2026-001"
                                   class="form-control form-control-sm @error('header_change_no') is-invalid @enderror">
                            @error('header_change_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">File Export SAP (.xlsx, .csv, .txt)</label>
                            <input type="file" name="file" accept=".xlsx,.csv,.txt"
                                   class="form-control form-control-sm @error('file') is-invalid @enderror" required>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <a href="{{ asset('templates/template-sap-bom-import.xlsx') }}" download="template-sap-bom-import.xlsx" class="btn btn-outline-success btn-sm">
                                <i class="bi bi-file-earmark-excel me-1"></i>Download Template Excel
                            </a>
                            <div class="d-flex gap-2">
                                <a href="{{ route('sap-snapshots.index') }}" class="btn btn-outline-secondary btn-sm">Batal</a>
                                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-upload me-1"></i>Import Snapshot</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-semibold small">Panduan Kolom File SAP</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th class="fw-medium">Kolom SAP</th>
                                <th class="fw-medium">Bagian</th>
                                <th class="fw-medium">Keterangan</th>
                                <th class="fw-medium">Contoh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="font-monospace">Material</td>
                                <td>Header</td>
                                <td>Kode material Bulk / FG</td>
                                <td class="font-monospace">CodeProduk 106</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">Material Number</td>
                                <td>Header</td>
                                <td>Nama / deskripsi produk</td>
                                <td>Produk 106</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">Plnt / BOM Usg / BOM / AltBOM / BOM St.</td>
                                <td>Header</td>
                                <td>Identitas plant &amp; dokumen BoM</td>
                                <td class="font-monospace">0100 / 1 / 00000082 / 1 / 1</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">Base quantity &amp; UoM (ke-1)</td>
                                <td>Header</td>
                                <td>Kuantitas dasar &amp; satuan header</td>
                                <td class="font-monospace">135,575 KG</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">Change No. (ke-1), Valid From, Valid to</td>
                                <td>Header</td>
                                <td>Nomor ECN &amp; masa berlaku BoM</td>
                                <td class="font-monospace">500000000720 (28/07/26)</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">BOM Description</td>
                                <td>Header</td>
                                <td>Deskripsi BoM SAP</td>
                                <td class="font-monospace">B1-192-00-08</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">Item &amp; Item ID</td>
                                <td>Item</td>
                                <td>Nomor baris &amp; ID item SAP</td>
                                <td class="font-monospace">0180 / A18</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">Component &amp; BOM component</td>
                                <td>Item</td>
                                <td>Kode &amp; nama komponen material</td>
                                <td class="font-monospace">Code Material 258</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">Quantity &amp; UoM (ke-2)</td>
                                <td>Item</td>
                                <td>Takaran &amp; satuan komponen</td>
                                <td class="font-monospace">11,450 KG</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">ICt &amp; BOMcat</td>
                                <td>Item</td>
                                <td>Kategori item (L/N) &amp; BoM (M)</td>
                                <td class="font-monospace">L / M</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">Change No. (ke-2), DeID, Valid to</td>
                                <td>Item</td>
                                <td>ECN item, status hapus, berlaku</td>
                                <td class="font-monospace">500000000257 / 31/12/99</td>
                            </tr>
                            <tr>
                                <td class="font-monospace">Str, Grp, StLoc, AltItm, UsagePr, Costing, Pr, id</td>
                                <td>Item</td>
                                <td>Atribut strategi, grup &amp; lokasi SAP</td>
                                <td class="font-monospace">2 / C1 / 01PS / 100 / X</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
