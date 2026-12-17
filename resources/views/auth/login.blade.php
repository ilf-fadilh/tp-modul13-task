@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 420px;">
    <div class="card-body">
        <h4 class="mb-3">Login</h4>
        <form action="{{ route('login') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex align-items-center gap-2 mb-3">
                <input type="checkbox" id="remember" name="remember" value="1" class="check">
                <label for="remember" class="small">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-solid theme-primary w-100">Login</button>
        </form>
        <p class="small text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
</div>
@endsection
