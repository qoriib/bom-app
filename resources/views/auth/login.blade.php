@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h2 class="h6 mb-3">Masuk ke Akun</h2>

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                required
                autofocus
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input id="remember" type="checkbox" name="remember" class="form-check-input">
            <label for="remember" class="form-check-label">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <hr class="my-3">
    <div class="small text-secondary">
        <div class="fw-semibold text-body mb-1">Akun Demo (password: <code>password</code>):</div>
        <div>Administrator: <code>admin@bomapp.test</code></div>
        <div>Reviewer: <code>reviewer@bomapp.test</code></div>
        <div>Approver: <code>approver@bomapp.test</code></div>
    </div>
@endsection
