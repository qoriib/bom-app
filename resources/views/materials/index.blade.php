@extends('layouts.dashboard')

@section('title', 'Pengelolaan Material')
@section('page-heading', 'Pengelolaan Material')

@section('content')
    @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
        <div class="card mb-3">
            <div class="card-body">
                <form method="POST" action="{{ route('materials.store') }}" class="row g-2 align-items-start">
                    @csrf
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Kode Material</label>
                        <input type="text" name="material_code" value="{{ old('material_code') }}" required placeholder="MAT-0300"
                               class="form-control form-control-sm @error('material_code') is-invalid @enderror">
                        @error('material_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small mb-1">Nama Material</label>
                        <input type="text" name="material_number" value="{{ old('material_number') }}" required placeholder="Nama Material"
                               class="form-control form-control-sm @error('material_number') is-invalid @enderror">
                        @error('material_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Tipe</label>
                        <select name="material_type" class="form-select form-select-sm @error('material_type') is-invalid @enderror">
                            @foreach ($materialTypes as $type)
                                <option value="{{ $type->value }}" @selected(old('material_type') === $type->value)>{{ $type->label() }}</option>
                            @endforeach
                        </select>
                        @error('material_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">UoM</label>
                        <input type="text" name="base_uom" value="{{ old('base_uom') }}" required placeholder="KG"
                               class="form-control form-control-sm @error('base_uom') is-invalid @enderror">
                        @error('base_uom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1 d-none d-md-block">&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-sm w-100">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th class="fw-medium">Kode Material</th>
                        <th class="fw-medium">Nama Material</th>
                        <th class="fw-medium">Tipe</th>
                        <th class="fw-medium">UoM</th>
                        @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
                            <th class="fw-medium text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materials as $material)
                        <tr>
                            <td class="font-monospace">{{ $material->material_code }}</td>
                            <td>{{ $material->material_number }}</td>
                            <td><span class="badge text-bg-secondary">{{ $material->material_type->label() }}</span></td>
                            <td class="font-monospace">{{ $material->base_uom }}</td>
                            @if (auth()->user()->role === \App\Enums\UserRole::Administrator)
                                <td class="text-end">
                                    <form method="POST" action="{{ route('materials.destroy', $material) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-pagination-footer :paginator="$materials" />
    </div>
@endsection
