@extends('layouts.base')

@section('body')
<div class="d-flex">
    {{-- Sidebar --}}
    <div class="sidebar d-flex flex-column p-3" style="width: 250px; min-width: 250px;">
        <a href="{{ route('home') }}" class="text-decoration-none mb-4">
            <h5 class="text-white fw-bold"><i class="bi bi-building text-warning me-2"></i>MKatering</h5>
            <small class="text-secondary">Portal Kantor</small>
        </a>
        <nav class="nav flex-column gap-1 flex-grow-1">
            <a class="nav-link @if(request()->routeIs('customer.dashboard')) active @endif" href="{{ route('customer.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link @if(request()->routeIs('customer.profile.*')) active @endif" href="{{ route('customer.profile.edit') }}">
                <i class="bi bi-person-badge"></i> Profil Kantor
            </a>
            <a class="nav-link @if(request()->routeIs('customer.search*')) active @endif" href="{{ route('customer.search') }}">
                <i class="bi bi-search"></i> Cari Katering
            </a>
            <a class="nav-link @if(request()->routeIs('customer.order.*')) active @endif" href="{{ route('customer.order.index') }}">
                <i class="bi bi-bag-check"></i> Pesanan Saya
            </a>
            <a class="nav-link @if(request()->routeIs('customer.invoice.*')) active @endif" href="{{ route('customer.invoice.index') }}">
                <i class="bi bi-receipt"></i> Invoice
            </a>
        </nav>
        <div class="mt-auto">
            <div class="text-secondary small mb-2">{{ Auth::user()->name }}</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
            </form>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="flex-grow-1" style="min-width: 0;">
        <div class="p-4">
            @php $popupMsg = session('success') ?: session('proof_success'); @endphp
            @if($popupMsg)
            {{-- Beautiful success popup --}}
            <div id="successOverlay" style="
                position:fixed;inset:0;background:rgba(0,0,0,.45);
                display:flex;align-items:center;justify-content:center;
                z-index:9999;">
                <div style="
                    background:#fff;border-radius:20px;padding:2.5rem 2rem;
                    max-width:380px;width:90%;text-align:center;
                    box-shadow:0 25px 60px rgba(0,0,0,.25);
                    animation:popIn .35s cubic-bezier(.175,.885,.32,1.275);">
                    <div style="
                        width:80px;height:80px;border-radius:50%;
                        background:linear-gradient(135deg,#f97316,#ea580c);
                        display:flex;align-items:center;justify-content:center;
                        margin:0 auto 1.25rem;
                        box-shadow:0 8px 20px rgba(249,115,22,.4);">
                        <i class="bi bi-check-lg" style="font-size:2.2rem;color:#fff;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color:#c2410c;">Berhasil!</h5>
                    <p class="text-muted mb-4" style="font-size:.95rem;line-height:1.5;">
                        {{ $popupMsg }}
                    </p>
                    <div style="height:4px;background:#e5e7eb;border-radius:4px;overflow:hidden;margin-bottom:1.25rem;">
                        <div id="successProgress" style="height:100%;width:100%;background:linear-gradient(90deg,#f97316,#ea580c);border-radius:4px;transition:width 2.8s linear;"></div>
                    </div>
                    <button onclick="closeSuccess()" class="btn px-5 fw-600" style="border-radius:50px;font-weight:600;background:linear-gradient(135deg,#f97316,#ea580c);color:#fff;border:none;">
                        OK
                    </button>
                </div>
            </div>
            <style>
                @keyframes popIn {
                    from { opacity:0; transform:scale(.6); }
                    to   { opacity:1; transform:scale(1); }
                }
            </style>
            <script>
                function closeSuccess() {
                    var el = document.getElementById('successOverlay');
                    el.style.transition = 'opacity .25s';
                    el.style.opacity = '0';
                    setTimeout(function(){ el.remove(); }, 260);
                }
                window.addEventListener('DOMContentLoaded', function() {
                    setTimeout(function() {
                        document.getElementById('successProgress').style.width = '0%';
                    }, 50);
                    setTimeout(closeSuccess, 3000);
                });
            </script>
            @endif
            @if(session('proof_error') || session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('proof_error') ?: session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
@endsection
