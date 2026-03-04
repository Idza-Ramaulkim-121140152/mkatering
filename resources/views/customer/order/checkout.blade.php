@extends('layouts.customer')

@section('title', 'Checkout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Konfirmasi Pesanan</h4>
    <a href="{{ route('customer.search.merchant', $merchant->slug) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        {{-- Order Form --}}
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-truck me-2 text-primary"></i>Detail Pengiriman</h6>

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('customer.order.store') }}" method="POST">
                @csrf
                <input type="hidden" name="merchant_id" value="{{ $merchant->id }}">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Pengiriman <span class="text-danger">*</span></label>
                    <input type="date" name="delivery_date" class="form-control @error('delivery_date') is-invalid @enderror"
                           value="{{ old('delivery_date') }}"
                           min="{{ now()->addDay()->format('Y-m-d') }}" required>
                    @error('delivery_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Minimum pengiriman besok.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Pengiriman <span class="text-danger">*</span></label>
                    <textarea name="delivery_address" class="form-control @error('delivery_address') is-invalid @enderror"
                              rows="3" required placeholder="Masukkan alamat lengkap pengiriman...">{{ old('delivery_address', $customer->address) }}</textarea>
                    @error('delivery_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan (opsional)</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Catatan tambahan untuk katering...">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-bag-check me-2"></i>Buat Pesanan & Generate Invoice
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        {{-- Order Summary --}}
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-receipt me-2 text-primary"></i>Ringkasan Pesanan</h6>

            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                @if($merchant->logo)
                    <img src="{{ asset('storage/' . $merchant->logo) }}" width="40" height="40" class="rounded-circle" alt="">
                @else
                    <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                        <i class="bi bi-shop text-warning"></i>
                    </div>
                @endif
                <div>
                    <div class="fw-semibold small">{{ $merchant->company_name }}</div>
                    <small class="text-muted">{{ $merchant->city }}</small>
                </div>
            </div>

            @foreach($cartItems as $item)
            <div class="d-flex justify-content-between mb-2">
                <div>
                    <div class="small fw-semibold">{{ $item['menu']->name }}</div>
                    <small class="text-muted">{{ $item['quantity'] }} x {{ $item['menu']->formatted_price }}</small>
                </div>
                <div class="small fw-semibold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
            </div>
            @endforeach

            <hr>
            <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">Subtotal</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">PPN (11%)</span>
                <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between fw-bold">
                <span>Total</span>
                <span class="text-primary fs-5">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <div class="alert alert-info mt-3 small">
                <i class="bi bi-info-circle me-2"></i>Invoice akan otomatis diterbitkan setelah pesanan dibuat.
            </div>
        </div>

        {{-- Customer Info --}}
        <div class="card p-4 mt-3">
            <h6 class="fw-bold mb-3">Informasi Pemesan</h6>
            <div class="small">
                <div class="fw-semibold">{{ $customer->company_name }}</div>
                <div class="text-muted">{{ $customer->city }}</div>
                <div class="text-muted">{{ $customer->phone }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
