@extends('layouts.customer')

@section('title', 'Dashboard Kantor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Selamat datang, {{ Auth::user()->name }}!</h4>
        <small class="text-muted">{{ $customer->company_name ?? 'Lengkapi profil kantor Anda' }}</small>
    </div>
    <a href="{{ route('customer.search') }}" class="btn btn-primary">
        <i class="bi bi-search me-2"></i>Cari Katering
    </a>
</div>

@if($customer)
{{-- Stats --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small mb-1">Total Pesanan</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h3>
                </div>
                <div class="fs-2 text-primary"><i class="bi bi-bag-check"></i></div>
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
                <div class="fs-2 text-warning"><i class="bi bi-clock-history"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small mb-1">Total Pengeluaran</p>
                    <h4 class="fw-bold mb-0 text-success" style="font-size:1.1rem;">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</h4>
                </div>
                <div class="fs-2 text-success"><i class="bi bi-wallet2"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small mb-1">Invoice Belum Dibayar</p>
                    <h3 class="fw-bold mb-0 text-danger">{{ $stats['unpaid_invoices'] }}</h3>
                </div>
                <div class="fs-2 text-danger"><i class="bi bi-receipt"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Orders --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Pesanan Terbaru</h6>
            <a href="{{ route('customer.order.index') }}" class="btn btn-sm btn-outline-primary">Semua Pesanan</a>
        </div>
        @if($recentOrders->isEmpty())
            <div class="text-center py-4">
                <i class="bi bi-bag fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada pesanan. <a href="{{ route('customer.search') }}">Cari katering sekarang!</a></p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Order</th>
                        <th>Katering</th>
                        <th>Tgl. Pengiriman</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Invoice</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_number }}</td>
                        <td>{{ $order->merchantProfile->company_name }}</td>
                        <td>{{ $order->delivery_date->format('d M Y') }}</td>
                        <td class="fw-semibold">{{ $order->formatted_total }}</td>
                        <td><span class="badge badge-status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                        <td>
                            @if($order->invoice)
                                <span class="badge bg-{{ $order->invoice->status_color }} small">{{ $order->invoice->status_label }}</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('customer.order.show', $order) }}" class="btn btn-sm btn-outline-secondary">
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
@else
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-2"></i>
    Profil kantor Anda belum lengkap.
    <a href="{{ route('customer.profile.edit') }}" class="alert-link">Lengkapi sekarang</a> untuk mulai memesan.
</div>
@endif

{{-- Featured Merchants --}}
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Katering Tersedia</h6>
            <a href="{{ route('customer.search') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="row g-3">
            @forelse($featuredMerchants as $merchant)
            <div class="col-md-4">
                <div class="card merchant-card border h-100">
                    <div class="card-body p-3">
                        <div class="fw-semibold">{{ $merchant->company_name }}</div>
                        <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $merchant->city }}</small>
                        @if($merchant->food_type)
                        <div><span class="badge bg-warning text-dark mt-1">{{ $merchant->food_type }}</span></div>
                        @endif
                        <a href="{{ route('customer.search.merchant', $merchant->slug) }}" class="btn btn-sm btn-primary w-100 mt-2">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-3">Belum ada katering tersedia.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
