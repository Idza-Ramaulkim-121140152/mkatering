@extends('layouts.customer')

@section('title', 'Profil Kantor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Profil Kantor</h4>
</div>

<div class="card p-4" style="max-width: 700px;">
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('customer.profile.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Perusahaan <span class="text-danger">*</span></label>
                <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                       value="{{ old('company_name', $customer->company_name ?? '') }}" required>
                @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor Telepon <span class="text-danger">*</span></label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone', $customer->phone ?? '') }}" required>
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kota <span class="text-danger">*</span></label>
                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                       value="{{ old('city', $customer->city ?? '') }}" required>
                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama PIC / Kontak Person</label>
                <input type="text" name="pic_name" class="form-control"
                       value="{{ old('pic_name', $customer->pic_name ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jumlah Karyawan</label>
                <input type="number" name="employee_count" class="form-control"
                       value="{{ old('employee_count', $customer->employee_count ?? 0) }}" min="0">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Alamat Kantor <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                          rows="3" required>{{ old('address', $customer->address ?? '') }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan Profil</button>
        </div>
    </form>
</div>
@endsection
