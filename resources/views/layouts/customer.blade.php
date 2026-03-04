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
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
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
