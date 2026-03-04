@extends('layouts.base')

@section('title', 'Daftar sebagai Kantor - Marketplace Katering')

@section('body')
<div class="min-vh-100 bg-light py-5">
    <div class="container" style="max-width: 700px;">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none">
                <h3 class="fw-bold"><i class="bi bi-shop-window text-warning me-2"></i>MKatering</h3>
            </a>
            <h5 class="fw-semibold mt-2">Daftar sebagai Kantor / Perusahaan</h5>
            <p class="text-muted small">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
        </div>

        <div class="card p-4">
            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('register.customer.post') }}" method="POST">
                @csrf
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-person me-2"></i>Informasi Akun</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Anda (PIC)</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="Nama lengkap" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Kantor</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="pic@perusahaan.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               placeholder="Min. 8 karakter" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-building me-2"></i>Informasi Perusahaan</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Perusahaan</label>
                        <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                               value="{{ old('company_name') }}" placeholder="PT / CV / Nama Perusahaan" required>
                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Telepon Kantor</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}" placeholder="021xxxxxxxx" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kota</label>
                        <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city') }}" placeholder="Jakarta, Surabaya, dll." required>
                        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama PIC / Kontak Person</label>
                        <input type="text" name="pic_name" class="form-control"
                               value="{{ old('pic_name') }}" placeholder="Nama penanggung jawab">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jumlah Karyawan (perkiraan)</label>
                        <input type="number" name="employee_count" class="form-control"
                               value="{{ old('employee_count', 0) }}" placeholder="50" min="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Kantor</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                                  rows="2" placeholder="Jl. ... No. ... Gedung, Lantai" required>{{ old('address') }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-4 fw-semibold">
                    <i class="bi bi-building-add me-2"></i>Daftar sebagai Kantor
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
