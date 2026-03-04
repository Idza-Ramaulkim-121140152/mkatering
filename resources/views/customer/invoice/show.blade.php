@extends('layouts.customer')

@section('title', 'Invoice ' . $invoice->invoice_number)

@push('styles')
<style>
@media print {
    .sidebar, .btn, .alert-info, nav { display: none !important; }
    .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
    body { background: white !important; }
}
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Invoice #{{ $invoice->invoice_number }}</h4>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer me-2"></i>Cetak</button>
        <a href="{{ route('customer.invoice.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="card p-4" id="invoice-content" style="max-width: 800px; margin: auto;">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3 class="fw-bold mb-0"><i class="bi bi-shop-window text-warning me-2"></i>Marketplace Katering</h3>
            <p class="text-muted small mb-0">Platform Katering Terpercaya</p>
        </div>
        <div class="text-end">
            <h4 class="fw-bold text-primary">INVOICE</h4>
            <p class="mb-0 fw-semibold">{{ $invoice->invoice_number }}</p>
            <span class="badge bg-{{ $invoice->status_color }}">{{ $invoice->status_label }}</span>
        </div>
    </div>

    <hr>

    {{-- Parties --}}
    <div class="row mb-4">
        <div class="col-sm-6">
            <p class="text-muted small mb-1">DARI:</p>
            <p class="fw-bold mb-1">{{ $invoice->order->merchantProfile->company_name }}</p>
            <p class="small text-muted mb-0">{{ $invoice->order->merchantProfile->address }}</p>
            <p class="small text-muted mb-0">{{ $invoice->order->merchantProfile->city }}</p>
            <p class="small text-muted mb-0">{{ $invoice->order->merchantProfile->phone }}</p>
        </div>
        <div class="col-sm-6">
            <p class="text-muted small mb-1">KEPADA:</p>
            <p class="fw-bold mb-1">{{ $invoice->order->customerProfile->company_name }}</p>
            <p class="small text-muted mb-0">{{ $invoice->order->customerProfile->address }}</p>
            <p class="small text-muted mb-0">{{ $invoice->order->customerProfile->city }}</p>
            <p class="small text-muted mb-0">{{ $invoice->order->customerProfile->phone }}</p>
        </div>
    </div>

    {{-- Invoice Details --}}
    <div class="row mb-4">
        <div class="col-sm-3">
            <p class="text-muted small mb-0">No. Order</p>
            <p class="fw-semibold">{{ $invoice->order->order_number }}</p>
        </div>
        <div class="col-sm-3">
            <p class="text-muted small mb-0">Tgl. Terbit</p>
            <p class="fw-semibold">{{ $invoice->issued_date->format('d M Y') }}</p>
        </div>
        <div class="col-sm-3">
            <p class="text-muted small mb-0">Jatuh Tempo</p>
            <p class="fw-semibold {{ $invoice->status === 'overdue' ? 'text-danger' : '' }}">
                {{ $invoice->due_date->format('d M Y') }}
            </p>
        </div>
        <div class="col-sm-3">
            <p class="text-muted small mb-0">Tgl. Pengiriman</p>
            <p class="fw-semibold">{{ $invoice->order->delivery_date->format('d M Y') }}</p>
        </div>
    </div>

    {{-- Items --}}
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Menu</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->order->orderItems as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->menu_name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-end">{{ $item->formatted_unit_price }}</td>
                    <td class="text-end">{{ $item->formatted_subtotal }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td colspan="4" class="text-end">Subtotal</td>
                    <td class="text-end">Rp {{ number_format($invoice->order->subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end">PPN (11%)</td>
                    <td class="text-end">Rp {{ number_format($invoice->order->tax, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end fw-bold fs-5">TOTAL</td>
                    <td class="text-end fw-bold fs-5 text-primary">{{ $invoice->formatted_amount }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    @if($invoice->status === 'paid')
    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>
        <strong>LUNAS</strong> — Dibayarkan pada {{ $invoice->paid_at?->format('d M Y H:i') }}
    </div>
    @elseif($invoice->status === 'waiting_confirmation')
    <div class="alert alert-info">
        <i class="bi bi-hourglass-split me-2"></i>
        <strong>Menunggu Konfirmasi</strong> — Bukti pembayaran Anda sudah diterima dan sedang ditinjau oleh pihak katering.
    </div>
    @else
    {{-- Informasi Rekening --}}
    @if($invoice->order->merchantProfile->bank_account_number)
    <div class="alert alert-light border mb-3">
        <p class="fw-semibold mb-2"><i class="bi bi-bank me-2 text-primary"></i>Informasi Rekening Pembayaran</p>
        <div class="row g-1 small">
            <div class="col-sm-4 text-muted">Bank</div>
            <div class="col-sm-8 fw-semibold">{{ $invoice->order->merchantProfile->bank_name ?? '-' }}</div>
            <div class="col-sm-4 text-muted">No. Rekening</div>
            <div class="col-sm-8 fw-semibold">{{ $invoice->order->merchantProfile->bank_account_number }}</div>
            <div class="col-sm-4 text-muted">Atas Nama</div>
            <div class="col-sm-8 fw-semibold">{{ $invoice->order->merchantProfile->bank_account_name ?? '-' }}</div>
            <div class="col-sm-4 text-muted">Jumlah Transfer</div>
            <div class="col-sm-8 fw-bold text-primary fs-6">{{ $invoice->formatted_amount }}</div>
        </div>
    </div>
    @else
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Harap melakukan pembayaran sebelum <strong>{{ $invoice->due_date->format('d M Y') }}</strong>.
        Hubungi katering untuk informasi rekening pembayaran.
    </div>
    @endif

    {{-- Upload Bukti Pembayaran --}}
    <div class="card border-primary mb-3">
        <div class="card-header bg-primary text-white fw-semibold">
            <i class="bi bi-upload me-2"></i>Upload Bukti Pembayaran
        </div>
        <div class="card-body">
            @if($invoice->payment_proof)
            <div class="mb-3">
                <p class="small text-muted mb-1">Bukti yang sudah diunggah:</p>
                <img src="{{ $invoice->payment_proof_url }}" alt="Bukti Pembayaran" class="img-thumbnail" style="max-height:200px;">
            </div>
            <p class="small text-muted">Unggah ulang jika ingin mengganti bukti pembayaran.</p>
            @endif
            <form action="{{ route('customer.invoice.upload-proof', $invoice) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Pilih File Bukti Transfer <span class="text-danger">*</span></label>
                    <input type="file" name="payment_proof" class="form-control @error('payment_proof') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/jpg" required>
                    <div class="form-text">Format: JPG, PNG. Maks 4MB.</div>
                    @error('payment_proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary w-100">
                    <i class="bi bi-send me-2"></i>Kirim Bukti Pembayaran
                </button>
            </form>
        </div>
    </div>
    @endif

    <div class="text-muted small text-center mt-3">
        Invoice ini diterbitkan secara otomatis oleh sistem Marketplace Katering.
    </div>
</div>
@endsection
