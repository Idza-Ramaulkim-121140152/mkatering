@extends('layouts.merchant')

@section('title', 'Daftar Invoice')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Daftar Invoice</h4>
</div>

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Invoice::STATUS_LABELS as $val => $label)
                        <option value="{{ $val }}" @selected(request('status') == $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary"><i class="bi bi-filter me-1"></i>Filter</button>
                <a href="{{ route('merchant.invoice.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($invoices->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-receipt fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada invoice.</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Invoice</th>
                        <th>No. Order</th>
                        <th>Kantor</th>
                        <th>Tgl. Terbit</th>
                        <th>Jatuh Tempo</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                    <tr>
                        <td class="fw-semibold">{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->order->order_number }}</td>
                        <td>{{ $invoice->order->customerProfile->company_name }}</td>
                        <td>{{ $invoice->issued_date->format('d M Y') }}</td>
                        <td class="{{ $invoice->status == 'overdue' ? 'text-danger fw-semibold' : '' }}">
                            {{ $invoice->due_date->format('d M Y') }}
                        </td>
                        <td class="fw-semibold">{{ $invoice->formatted_amount }}</td>
                        <td>
                            <span class="badge bg-{{ $invoice->status_color }}">{{ $invoice->status_label }}</span>
                        </td>
                        <td>
                            <a href="{{ route('merchant.invoice.show', $invoice) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $invoices->links() }}</div>
        @endif
    </div>
</div>
@endsection
