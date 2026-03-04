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

                @php
                    $nextStatus = match($order->status) {
                        'pending'   => ['value' => 'confirmed',  'label' => 'Konfirmasi Pesanan', 'icon' => 'bi-check2-circle',   'color' => 'success'],
                        'confirmed' => ['value' => 'preparing',  'label' => 'Mulai Diproses',     'icon' => 'bi-fire',             'color' => 'warning'],
                        'preparing' => ['value' => 'delivered',  'label' => 'Tandai Terkirim',    'icon' => 'bi-truck',            'color' => 'primary'],
                        default     => null,
                    };
                @endphp
                @if($nextStatus)
                <hr>
                <h6 class="fw-semibold mb-3">Update Status</h6>
                @php
                    $invoicePaid = $order->invoice && $order->invoice->status === 'paid';
                    $blockDeliver = $nextStatus['value'] === 'delivered' && !$invoicePaid;
                @endphp
                @if($blockDeliver)
                <div class="alert alert-warning py-2 small mb-2">
                    <i class="bi bi-lock me-1"></i>
                    <strong>Pembayaran belum dikonfirmasi.</strong> Konfirmasi pembayaran invoice terlebih dahulu sebelum menandai pesanan sebagai terkirim.
                    @if($order->invoice)
                    <div class="mt-1">
                        Status invoice saat ini:
                        <span class="badge bg-{{ $order->invoice->status_color }}">{{ $order->invoice->status_label }}</span>
                        @if($order->invoice->status === 'waiting_confirmation')
                        — <a href="{{ route('merchant.invoice.show', $order->invoice) }}" class="alert-link">Konfirmasi sekarang</a>
                        @endif
                    </div>
                    @endif
                </div>
                <button class="btn btn-{{ $nextStatus['color'] }} w-100 mb-2" disabled>
                    <i class="bi {{ $nextStatus['icon'] }} me-1"></i>{{ $nextStatus['label'] }}
                </button>
                @else
                <form action="{{ route('merchant.order.update-status', $order) }}" method="POST" class="mb-2">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="{{ $nextStatus['value'] }}">
                    <button class="btn btn-{{ $nextStatus['color'] }} w-100">
                        <i class="bi {{ $nextStatus['icon'] }} me-1"></i>{{ $nextStatus['label'] }}
                    </button>
                </form>
                @endif
                @if(in_array($order->status, ['pending', 'confirmed']))
                <form action="{{ route('merchant.order.update-status', $order) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="cancelled">
                    <button class="btn btn-outline-danger w-100">
                        <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
                    </button>
                </form>
                @endif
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
