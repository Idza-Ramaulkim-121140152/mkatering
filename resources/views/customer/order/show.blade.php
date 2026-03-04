@extends('layouts.customer')

@section('title', 'Detail Pesanan #' . $order->order_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Detail Pesanan #{{ $order->order_number }}</h4>
    <a href="{{ route('customer.order.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Items --}}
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

        {{-- Delivery --}}
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Informasi Pengiriman</h6>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Tanggal Pengiriman</div>
                    <div class="col-sm-8 fw-semibold">{{ $order->delivery_date->format('d F Y') }}</div>
                </div>
                <hr class="my-2">
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Alamat Pengiriman</div>
                    <div class="col-sm-8">{{ $order->delivery_address }}</div>
                </div>
                @if($order->notes)
                <hr class="my-2">
                <div class="row">
                    <div class="col-sm-4 text-muted">Catatan</div>
                    <div class="col-sm-8">{{ $order->notes }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Merchant Info --}}
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Katering</h6>
                <p class="fw-semibold mb-1">{{ $order->merchantProfile->company_name }}</p>
                <p class="small text-muted mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $order->merchantProfile->city }}</p>
                <p class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $order->merchantProfile->phone }}</p>
            </div>
        </div>

        {{-- Status --}}
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Status Pesanan</h6>
                <span class="badge badge-status-{{ $order->status }} fs-6">{{ $order->status_label }}</span>
                <p class="text-muted small mt-2 mb-0">Dibuat: {{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        {{-- Invoice & Pembayaran --}}
        @if($order->invoice)
        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-receipt me-2"></i>Invoice & Pembayaran</div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-semibold">{{ $order->invoice->invoice_number }}</span>
                    <span class="badge bg-{{ $order->invoice->status_color }}">{{ $order->invoice->status_label }}</span>
                </div>
                <p class="small text-muted mb-1">Diterbitkan: {{ $order->invoice->issued_date->format('d M Y') }}</p>
                <p class="small text-muted mb-3">Jatuh Tempo: {{ $order->invoice->due_date->format('d M Y') }}</p>

                @if($order->invoice->status === 'paid')
                {{-- LUNAS --}}
                <div class="alert alert-success py-2 small mb-3">
                    <i class="bi bi-check-circle me-1"></i>
                    <strong>Lunas</strong> — {{ $order->invoice->paid_at?->format('d M Y, H:i') }}
                </div>

                @elseif($order->invoice->status === 'waiting_confirmation')
                {{-- Menunggu konfirmasi --}}
                <div class="alert alert-info py-2 small mb-3">
                    <i class="bi bi-hourglass-split me-1"></i>
                    <strong>Bukti dikirim</strong> — Menunggu konfirmasi dari katering.
                </div>
                @if($order->invoice->payment_proof)
                <p class="small text-muted mb-1">Bukti yang diunggah:</p>
                <img src="{{ $order->invoice->payment_proof_url }}" alt="Bukti Pembayaran" class="img-thumbnail mb-3" style="max-height:160px;">
                @endif

                @else
                {{-- Belum bayar / overdue: tampilkan rekening & form upload --}}
                @if($order->merchantProfile->bank_account_number)
                <div class="bg-light rounded p-3 mb-3 small">
                    <p class="fw-semibold mb-2"><i class="bi bi-bank me-1 text-primary"></i>Rekening Pembayaran</p>
                    <div class="row g-1">
                        <div class="col-5 text-muted">Bank</div>
                        <div class="col-7 fw-semibold">{{ $order->merchantProfile->bank_name ?? '-' }}</div>
                        <div class="col-5 text-muted">No. Rekening</div>
                        <div class="col-7 fw-semibold">{{ $order->merchantProfile->bank_account_number }}</div>
                        <div class="col-5 text-muted">Atas Nama</div>
                        <div class="col-7 fw-semibold">{{ $order->merchantProfile->bank_account_name ?? '-' }}</div>
                        <div class="col-5 text-muted">Jumlah</div>
                        <div class="col-7 fw-bold text-primary">{{ $order->invoice->formatted_amount }}</div>
                    </div>
                </div>
                @endif

                <form action="{{ route('customer.invoice.upload-proof', $order->invoice) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label small fw-semibold">Upload Bukti Transfer</label>
                    <input type="file" name="payment_proof"
                           class="form-control form-control-sm @error('payment_proof') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/jpg" required>
                    <div class="form-text">JPG / PNG, maks 4MB.</div>
                    @error('payment_proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <button class="btn btn-primary btn-sm w-100 mt-2">
                        <i class="bi bi-send me-1"></i>Kirim Bukti Pembayaran
                    </button>
                </form>
                @endif

                <a href="{{ route('customer.invoice.show', $order->invoice) }}" class="btn btn-sm btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-eye me-1"></i>Lihat Invoice Lengkap
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
