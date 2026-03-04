@extends('layouts.customer')

@section('title', 'Pesanan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Pesanan Saya</h4>
    <a href="{{ route('customer.search') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Pesan Lagi
    </a>
</div>

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Order::STATUS_LABELS as $val => $label)
                        <option value="{{ $val }}" @selected(request('status') == $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('customer.order.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($orders->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-bag-x fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada pesanan.<br><a href="{{ route('customer.search') }}">Cari katering sekarang!</a></p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Order</th>
                        <th>Katering</th>
                        <th>Tgl. Pengiriman</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Invoice</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_number }}</td>
                        <td>{{ $order->merchantProfile->company_name }}</td>
                        <td>{{ $order->delivery_date->format('d M Y') }}</td>
                        <td>{{ $order->orderItems->count() }} item</td>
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
                            <a href="{{ route('customer.order.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
@endsection
