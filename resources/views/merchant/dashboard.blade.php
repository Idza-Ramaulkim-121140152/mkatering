@extends('layouts.merchant')

@section('title', 'Dashboard Merchant')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Selamat datang, {{ Auth::user()->name }}!</h4>
        <small class="text-muted">{{ $merchant->company_name ?? 'Lengkapi profil Anda' }}</small>
    </div>
    <a href="{{ route('merchant.menu.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Menu
    </a>
</div>

{{-- Stats --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small mb-1">Total Menu</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_menus'] }}</h3>
                </div>
                <div class="text-warning fs-2"><i class="bi bi-menu-button-wide"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small mb-1">Total Pesanan</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h3>
                </div>
                <div class="text-primary fs-2"><i class="bi bi-bag-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small mb-1">Menunggu Konfirmasi</p>
                    <h3 class="fw-bold mb-0 text-warning">{{ $stats['pending_orders'] }}</h3>
                </div>
                <div class="text-warning fs-2"><i class="bi bi-clock-history"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small mb-1">Total Pendapatan</p>
                    <h4 class="fw-bold mb-0 text-success" style="font-size: 1.1rem;">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h4>
                </div>
                <div class="text-success fs-2"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Orders --}}
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Pesanan Terbaru</h6>
            <a href="{{ route('merchant.order.index') }}" class="btn btn-sm btn-outline-primary">Semua Pesanan</a>
        </div>
        @if($recentOrders->isEmpty())
            <div class="text-center py-4">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada pesanan masuk.</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Order</th>
                        <th>Kantor</th>
                        <th>Tgl. Pengiriman</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td><span class="fw-semibold">{{ $order->order_number }}</span></td>
                        <td>{{ $order->customerProfile->company_name }}</td>
                        <td>{{ $order->delivery_date->format('d M Y') }}</td>
                        <td class="fw-semibold">{{ $order->formatted_total }}</td>
                        <td>
                            <span class="badge badge-status-{{ $order->status }}">{{ $order->status_label }}</span>
                        </td>
                        <td>
                            <a href="{{ route('merchant.order.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
