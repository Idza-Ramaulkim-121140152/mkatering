@extends('layouts.merchant')

@section('title', 'Invoice ' . $invoice->invoice_number)

@push('styles')
<style>
@media print {
    .sidebar, .btn, .alert, form { display: none !important; }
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
        <a href="{{ route('merchant.invoice.index') }}" class="btn btn-outline-secondary">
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
    {{-- Bukti Pembayaran --}}
    <div class="card border-warning mb-3">
        <div class="card-header bg-warning text-dark fw-semibold">
            <i class="bi bi-clock-history me-2"></i>Menunggu Konfirmasi Pembayaran
        </div>
        <div class="card-body">
            <p class="mb-3">Pelanggan telah mengunggah bukti pembayaran. Tinjau bukti di bawah ini lalu konfirmasi jika sudah sesuai.</p>
            @if($invoice->payment_proof)
            <div class="text-center mb-3">
                <p class="small text-muted mb-2 fw-semibold">Bukti Pembayaran:</p>
                <a href="{{ $invoice->payment_proof_url }}" target="_blank">
                    <img src="{{ $invoice->payment_proof_url }}" alt="Bukti Pembayaran"
                         class="img-thumbnail shadow-sm" style="max-height:350px; max-width:100%;">
                </a>
                <p class="small text-muted mt-1">Klik gambar untuk memperbesar</p>
            </div>
            @endif
            <form action="{{ route('merchant.invoice.confirm-payment', $invoice) }}" method="POST" id="confirmPaymentForm">
                @csrf
                <button type="button" class="btn btn-success w-100 fw-semibold"
                        onclick="showConfirmPayment('{{ $invoice->formatted_amount }}')">
                    <i class="bi bi-check2-circle me-2"></i>Konfirmasi Pembayaran — Tandai Lunas
                </button>
            </form>

            {{-- Custom Confirmation Modal --}}
            <div id="confirmModal" style="
                display:none;position:fixed;inset:0;
                background:rgba(0,0,0,.5);
                z-index:9999;align-items:center;justify-content:center;">
                <div style="
                    background:#fff;border-radius:20px;padding:2.5rem 2rem;
                    max-width:400px;width:90%;text-align:center;
                    box-shadow:0 25px 60px rgba(0,0,0,.3);
                    animation:popIn .3s cubic-bezier(.175,.885,.32,1.275);">
                    <div style="
                        width:72px;height:72px;border-radius:50%;
                        background:linear-gradient(135deg,#f59e0b,#d97706);
                        display:flex;align-items:center;justify-content:center;
                        margin:0 auto 1.25rem;
                        box-shadow:0 8px 20px rgba(245,158,11,.4);">
                        <i class="bi bi-shield-check" style="font-size:2rem;color:#fff;"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Konfirmasi Pembayaran</h5>
                    <p class="text-muted mb-1" style="font-size:.9rem;">Anda akan menandai invoice ini sebagai</p>
                    <p class="fw-bold text-success fs-5 mb-1" id="modalAmount"></p>
                    <p class="text-muted mb-4" style="font-size:.85rem;">sebagai <strong>LUNAS</strong>. Tindakan ini tidak dapat dibatalkan.</p>
                    <div class="d-flex gap-2">
                        <button type="button" onclick="closeConfirm()"
                            class="btn btn-outline-secondary flex-fill" style="border-radius:50px;">
                            Batal
                        </button>
                        <button type="button" onclick="submitConfirm()"
                            class="btn btn-success flex-fill fw-semibold" style="border-radius:50px;">
                            <i class="bi bi-check2 me-1"></i>Ya, Konfirmasi
                        </button>
                    </div>
                </div>
            </div>
            <style>
                @keyframes popIn {
                    from { opacity:0; transform:scale(.6); }
                    to   { opacity:1; transform:scale(1); }
                }
            </style>
            <script>
                function showConfirmPayment(amount) {
                    document.getElementById('modalAmount').textContent = amount;
                    var m = document.getElementById('confirmModal');
                    m.style.display = 'flex';
                }
                function closeConfirm() {
                    document.getElementById('confirmModal').style.display = 'none';
                }
                function submitConfirm() {
                    document.getElementById('confirmPaymentForm').submit();
                }
                // Close on backdrop click
                document.getElementById('confirmModal').addEventListener('click', function(e) {
                    if (e.target === this) closeConfirm();
                });
            </script>
        </div>
    </div>
    @else
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Menunggu pembayaran dari pelanggan sebelum <strong>{{ $invoice->due_date->format('d M Y') }}</strong>.
    </div>
    @endif

    <div class="text-muted small text-center mt-3">
        Invoice ini diterbitkan secara otomatis oleh sistem Marketplace Katering.
    </div>
</div>
@endsection
