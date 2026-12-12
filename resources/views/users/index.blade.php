@extends('layouts.dashboard')

@section('title', 'Pengelolaan Pengguna')
@section('page-heading', 'Pengelolaan Pengguna')

@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}" class="row g-2 align-items-start">
                @csrf
                <div class="col-md-2">
                    <label class="form-label small mb-1">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="form-control form-control-sm @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="form-control form-control-sm @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Password</label>
                    <input type="password" name="password" required minlength="8"
                           class="form-control form-control-sm @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Role</label>
                    <select name="role" class="form-select form-select-sm @error('role') is-invalid @enderror">
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                        @endforeach
                    </select>
                    @error('role')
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

    <div class="card pb-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th class="fw-medium">Nama</th>
                        <th class="fw-medium">Email</th>
                        <th class="fw-medium">Role</th>
                        <th class="fw-medium">Status</th>
                        <th class="fw-medium text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td class="font-monospace">{{ $user->email }}</td>
                            <td>
                                <form method="POST" action="{{ route('users.update-role', $user) }}" class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="form-select form-select-sm" style="width: auto;">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Simpan</button>
                                </form>
                            </td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'text-bg-success' : 'text-bg-danger' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('users.toggle-status', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-pagination-footer :paginator="$users" />
    </div>
@endsection
