@extends('layouts.merchant')

@section('title', 'Profil Merchant')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Profil Merchant</h4>
</div>

<div class="card p-4">
    <form action="{{ route('merchant.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
        @endif

        <div class="row g-4">
            {{-- Logo --}}
            <div class="col-12">
                <label class="form-label fw-semibold">Logo Perusahaan</label>
                <div class="d-flex align-items-center gap-3">
                    @if($merchant && $merchant->logo)
                        <img src="{{ asset('storage/' . $merchant->logo) }}" width="80" height="80" class="rounded-circle object-fit-cover border" alt="Logo">
                    @else
                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:80px;height:80px;">
                            <i class="bi bi-shop fs-2 text-warning"></i>
                        </div>
                    @endif
                    <input type="file" name="logo" class="form-control w-auto" accept="image/*">
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Perusahaan Katering <span class="text-danger">*</span></label>
                <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                       value="{{ old('company_name', $merchant->company_name ?? '') }}" required>
                @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor Telepon <span class="text-danger">*</span></label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone', $merchant->phone ?? '') }}" required>
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kota <span class="text-danger">*</span></label>
                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                       value="{{ old('city', $merchant->city ?? '') }}" required>
                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Jenis Makanan Utama</label>
                <input type="text" name="food_type" class="form-control"
                       value="{{ old('food_type', $merchant->food_type ?? '') }}"
                       placeholder="Nasi box, Seafood, Vegetarian, dll.">
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                          rows="2" required>{{ old('address', $merchant->address ?? '') }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4"
                          placeholder="Ceritakan tentang katering Anda...">{{ old('description', $merchant->description ?? '') }}</textarea>
            </div>

            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_open" id="is_open" value="1"
                           @if(old('is_open', $merchant->is_open ?? true)) checked @endif>
                    <label class="form-check-label fw-semibold" for="is_open">Katering Sedang Buka / Menerima Pesanan</label>
                </div>
            </div>

            {{-- Bank Account --}}
            <div class="col-12">
                <hr class="my-2">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-bank me-2"></i>Informasi Rekening Pembayaran</h6>
                <p class="text-muted small mb-3">Informasi rekening ini akan ditampilkan kepada pelanggan saat melakukan pembayaran invoice.</p>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Nama Bank</label>
                <input type="text" name="bank_name" class="form-control"
                       value="{{ old('bank_name', $merchant->bank_name ?? '') }}"
                       placeholder="BCA, BRI, BNI, Mandiri, dll.">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Nomor Rekening</label>
                <input type="text" name="bank_account_number" class="form-control"
                       value="{{ old('bank_account_number', $merchant->bank_account_number ?? '') }}"
                       placeholder="1234567890">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Atas Nama</label>
                <input type="text" name="bank_account_name" class="form-control"
                       value="{{ old('bank_account_name', $merchant->bank_account_name ?? '') }}"
                       placeholder="Nama pemilik rekening">
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-2"></i>Simpan Profil
            </button>
        </div>
    </form>
</div>
@endsection
