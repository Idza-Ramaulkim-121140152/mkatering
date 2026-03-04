@extends('layouts.base')

@section('title', 'Marketplace Katering - Platform Kerjasama Katering & Kantor')

@section('body')
{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-shop-window text-warning me-2"></i>
            Marketplace<span>Katering</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li><a class="btn btn-sm btn-outline-primary" href="{{ route('register.merchant') }}">Daftar sebagai Katering</a></li>
                    <li><a class="btn btn-sm btn-primary" href="{{ route('register.customer') }}">Daftar sebagai Kantor</a></li>
                @else
                    @if(Auth::user()->isMerchant())
                        <li><a class="btn btn-sm btn-primary" href="{{ route('merchant.dashboard') }}">Portal Merchant</a></li>
                    @else
                        <li><a class="btn btn-sm btn-primary" href="{{ route('customer.dashboard') }}">Portal Kantor</a></li>
                    @endif
                @endguest
            </ul>
        </div>
    </div>
</nav>

{{-- Hero --}}
<section class="hero-section text-white py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="fw-bold display-5">Platform Katering untuk Kantor Modern</h1>
                <p class="lead mt-3 opacity-90">Hubungkan perusahaan katering terbaik dengan kantor yang membutuhkan makan siang berkualitas. Mudah, cepat, dan terpercaya.</p>
                <div class="d-flex gap-3 mt-4 flex-wrap">
                    <a href="{{ route('register.customer') }}" class="btn btn-light btn-lg fw-semibold">
                        <i class="bi bi-building me-2"></i>Saya Kantor / Perusahaan
                    </a>
                    <a href="{{ route('register.merchant') }}" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-shop me-2"></i>Saya Penyedia Katering
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <i class="bi bi-grid-3x3-gap-fill" style="font-size: 8rem; opacity: .25;"></i>
            </div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Kenapa Pilih Kami?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="bg-warning bg-opacity-10 d-inline-flex rounded-circle p-3 mb-3">
                        <i class="bi bi-search fs-2 text-warning"></i>
                    </div>
                    <h5 class="fw-bold">Temukan Katering Terbaik</h5>
                    <p class="text-muted">Cari dan bandingkan berbagai pilihan katering berdasarkan lokasi, jenis makanan, dan harga.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="bg-primary bg-opacity-10 d-inline-flex rounded-circle p-3 mb-3">
                        <i class="bi bi-bag-check fs-2" style="color: var(--primary)"></i>
                    </div>
                    <h5 class="fw-bold">Pesan dengan Mudah</h5>
                    <p class="text-muted">Pilih menu, tentukan jumlah porsi dan tanggal pengiriman — semua dalam satu platform.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="bg-success bg-opacity-10 d-inline-flex rounded-circle p-3 mb-3">
                        <i class="bi bi-receipt fs-2 text-success"></i>
                    </div>
                    <h5 class="fw-bold">Invoice Otomatis</h5>
                    <p class="text-muted">Setiap pesanan langsung menghasilkan invoice yang dapat diakses oleh kedua pihak.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Featured Merchants --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Katering Pilihan</h2>
            @auth
                @if(Auth::user()->isCustomer())
                <a href="{{ route('customer.search') }}" class="btn btn-outline-primary">Lihat Semua</a>
                @endif
            @endauth
        </div>
        <div class="row g-4">
            @forelse($featuredMerchants as $merchant)
            <div class="col-md-4">
                <div class="card merchant-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                                @if($merchant->logo)
                                    <img src="{{ asset('storage/' . $merchant->logo) }}" width="40" height="40" class="rounded-circle" alt="{{ $merchant->company_name }}">
                                @else
                                    <i class="bi bi-shop fs-4 text-warning"></i>
                                @endif
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">{{ $merchant->company_name }}</h6>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $merchant->city }}</small>
                            </div>
                        </div>
                        @if($merchant->food_type)
                        <span class="badge bg-warning text-dark mb-2">{{ $merchant->food_type }}</span>
                        @endif
                        <p class="text-muted small mb-3">{{ Str::limit($merchant->description, 100) }}</p>
                        @auth
                            @if(Auth::user()->isCustomer())
                            <a href="{{ route('customer.search.merchant', $merchant->slug) }}" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-eye me-1"></i> Lihat Menu
                            </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary w-100">Login untuk Pesan</a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-shop fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada katering yang terdaftar.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0 opacity-75">&copy; {{ date('Y') }} Marketplace Katering. Platform kerjasama katering &amp; kantor.</p>
    </div>
</footer>
@endsection
