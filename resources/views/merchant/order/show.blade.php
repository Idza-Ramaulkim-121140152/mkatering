@extends('layouts.merchant')

@section('title', 'Detail Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Detail Pesanan #{{ $order->order_number }}</h4>
    <a href="{{ route('merchant.order.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Order Items --}}
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Item Pesanan</h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                            <tr>
                                <td>{{ $item->menu_name }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">{{ $item->formatted_unit_price }}</td>
                                <td class="text-end fw-semibold">{{ $item->formatted_subtotal }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end">Subtotal</td>
                                <td class="text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">PPN 11%</td>
                                <td class="text-end">Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total</td>
                                <td class="text-end fw-bold text-primary">{{ $order->formatted_total }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Delivery Info --}}
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Informasi Pengiriman</h6>
                <div class="row">
                    <div class="col-sm-4 text-muted">Tanggal Pengiriman</div>
                    <div class="col-sm-8 fw-semibold">{{ $order->delivery_date->format('d F Y') }}</div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-4 text-muted">Alamat Pengiriman</div>
                    <div class="col-sm-8">{{ $order->delivery_address }}</div>
                </div>
                @if($order->notes)
                <hr>
                <div class="row">
                    <div class="col-sm-4 text-muted">Catatan</div>
                    <div class="col-sm-8">{{ $order->notes }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Customer Info --}}
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Informasi Kantor</h6>
                <p class="fw-semibold mb-1">{{ $order->customerProfile->company_name }}</p>
                <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $order->customerProfile->city }}</p>
                <p class="text-muted small mb-1"><i class="bi bi-telephone me-1"></i>{{ $order->customerProfile->phone }}</p>
                <p class="text-muted small"><i class="bi bi-person me-1"></i>{{ $order->customerProfile->user->name }}</p>
            </div>
        </div>

        {{-- Status --}}
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Status Pesanan</h6>
                <span class="badge badge-status-{{ $order->status }} fs-6">{{ $order->status_label }}</span>

                @if(!in_array($order->status, ['delivered', 'cancelled']))
                <hr>
                <h6 class="fw-semibold">Update Status</h6>
                <form action="{{ route('merchant.order.update-status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select form-select-sm mb-2">
                        @foreach(\App\Models\Order::STATUS_LABELS as $val => $label)
                            @if($val !== 'pending')
                            <option value="{{ $val }}" @selected($order->status == $val)>{{ $label }}</option>
                            @endif
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-check2-circle me-1"></i>Update Status
                    </button>
                </form>
                @endif
            </div>
        </div>

        {{-- Invoice --}}
        @if($order->invoice)
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Invoice</h6>
                <p class="mb-1"><strong>{{ $order->invoice->invoice_number }}</strong></p>
                <p class="text-muted small mb-1">Jatuh tempo: {{ $order->invoice->due_date->format('d M Y') }}</p>
                <span class="badge bg-{{ $order->invoice->status == 'paid' ? 'success' : ($order->invoice->status == 'overdue' ? 'danger' : 'warning') }}">
                    {{ $order->invoice->status_label }}
                </span>
                <a href="{{ route('merchant.invoice.show', $order->invoice) }}" class="btn btn-sm btn-outline-primary w-100 mt-2">
                    <i class="bi bi-receipt me-1"></i>Lihat Invoice
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
