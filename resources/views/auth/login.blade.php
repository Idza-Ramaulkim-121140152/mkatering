@extends('layouts.base')

@section('title', 'Login - Marketplace Katering')

@section('body')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light py-5">
    <div class="w-100" style="max-width: 420px; padding: 0 1rem;">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none">
                <h3 class="fw-bold"><i class="bi bi-shop-window text-warning me-2"></i>MKatering</h3>
            </a>
            <p class="text-muted">Masuk ke akun Anda</p>
        </div>

        <div class="card p-4">
            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="email@perusahaan.com" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
            </form>

            <hr class="my-4">
            <p class="text-center text-muted small mb-2">Belum punya akun?</p>
            <div class="d-flex gap-2">
                <a href="{{ route('register.merchant') }}" class="btn btn-outline-secondary btn-sm w-50">Daftar Katering</a>
                <a href="{{ route('register.customer') }}" class="btn btn-outline-primary btn-sm w-50">Daftar Kantor</a>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="text-muted small"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
