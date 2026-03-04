@extends('layouts.customer')

@section('title', $merchant->company_name . ' - Marketplace Katering')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.search') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

{{-- Merchant Info --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-4">
            @if($merchant->logo)
                <img src="{{ asset('storage/' . $merchant->logo) }}" width="80" height="80"
                     class="rounded-circle object-fit-cover border" alt="{{ $merchant->company_name }}">
            @else
                <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:80px;height:80px;">
                    <i class="bi bi-shop fs-1 text-warning"></i>
                </div>
            @endif
            <div class="flex-grow-1">
                <h5 class="fw-bold mb-1">{{ $merchant->company_name }}</h5>
                <div class="d-flex flex-wrap gap-3 text-muted small">
                    <span><i class="bi bi-geo-alt me-1"></i>{{ $merchant->city }}</span>
                    <span><i class="bi bi-telephone me-1"></i>{{ $merchant->phone }}</span>
                    @if($merchant->food_type)
                    <span class="badge bg-warning text-dark">{{ $merchant->food_type }}</span>
                    @endif
                </div>
                @if($merchant->description)
                <p class="text-muted mb-0 mt-2">{{ $merchant->description }}</p>
                @endif
            </div>
            <div>
                @if($merchant->is_open)
                    <span class="badge bg-success fs-6">Buka</span>
                @else
                    <span class="badge bg-secondary fs-6">Tutup</span>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Cart Summary Bar --}}
<div id="cart-bar" class="alert alert-primary d-none sticky-top" style="top: 1rem; z-index: 100;">
    <div class="d-flex align-items-center justify-content-between">
        <span><i class="bi bi-cart3 me-2"></i>Keranjang: <strong id="cart-count">0</strong> item</span>
        <a href="{{ route('customer.order.checkout', $merchant->slug) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-arrow-right-circle me-1"></i>Lanjut Checkout
        </a>
    </div>
</div>

{{-- Menu --}}
@if($menus->isEmpty())
<div class="text-center py-5">
    <i class="bi bi-menu-button-wide fs-1 text-muted"></i>
    <p class="text-muted mt-2">Belum ada menu tersedia dari katering ini.</p>
</div>
@else
    @foreach($menus as $category => $items)
    <div class="mb-4">
        <h5 class="fw-bold text-capitalize mb-3">
            <i class="bi bi-{{ $category == 'makanan' ? 'egg-fried' : ($category == 'minuman' ? 'cup-straw' : 'grid-3x3-gap') }} me-2 text-primary"></i>
            {{ ucfirst($category) }}
        </h5>
        <div class="row g-3">
            @foreach($items as $menu)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($menu->photo)
                        <img src="{{ asset('storage/' . $menu->photo) }}" class="card-img-top" style="height:160px;object-fit:cover;" alt="{{ $menu->name }}">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px;">
                            <i class="bi bi-image fs-1 text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-1">{{ $menu->name }}</h6>
                        <p class="text-muted small mb-2">{{ Str::limit($menu->description, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-primary">{{ $menu->formatted_price }}</span>
                                <small class="text-muted">/porsi</small>
                            </div>
                            <small class="text-muted">Min: {{ $menu->min_order }}x</small>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 p-3">
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="form-control form-control-sm" id="qty-{{ $menu->id }}"
                                   value="{{ $menu->min_order }}" min="{{ $menu->min_order }}" style="width: 80px;">
                            <button class="btn btn-sm btn-primary flex-grow-1"
                                    onclick="addToCart({{ $menu->id }}, {{ $merchant->id }})">
                                <i class="bi bi-cart-plus me-1"></i>Tambah
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
@endif

@push('scripts')
<script>
const cartBar = document.getElementById('cart-bar');
const cartCount = document.getElementById('cart-count');

function addToCart(menuId, merchantId) {
    const qty = parseInt(document.getElementById('qty-' + menuId).value);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    fetch('{{ route("customer.cart.add") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ menu_id: menuId, quantity: qty, merchant_id: merchantId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            cartCount.textContent = data.count;
            cartBar.classList.remove('d-none');

            // Show toast
            showToast(data.message);
        }
    })
    .catch(e => console.error(e));
}

function showToast(msg) {
    const el = document.createElement('div');
    el.className = 'position-fixed bottom-0 end-0 p-3 toast-container';
    el.style.zIndex = 1100;
    el.innerHTML = `
        <div class="toast show align-items-center text-bg-success border-0">
            <div class="d-flex">
                <div class="toast-body"><i class="bi bi-check-circle me-2"></i>${msg}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="this.closest('.toast-container').remove()"></button>
            </div>
        </div>`;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 3000);
}
</script>
@endpush
@endsection
