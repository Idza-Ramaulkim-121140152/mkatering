<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $customer = Auth::user()->customerProfile;

        $query = Invoice::whereHas('order', fn($q) =>
            $q->where('customer_profile_id', $customer->id)
        )->with(['order.merchantProfile', 'order.orderItems'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->paginate(10)->withQueryString();

        return view('customer.invoice.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $customer = Auth::user()->customerProfile;
        $this->authorizeInvoice($invoice, $customer);

        $invoice->load(['order.merchantProfile', 'order.customerProfile.user', 'order.orderItems.menu']);

        return view('customer.invoice.show', compact('invoice'));
    }

    private function authorizeInvoice(Invoice $invoice, $customer)
    {
        if (!$customer || $invoice->order->customer_profile_id !== $customer->id) {
            abort(403, 'Akses tidak diizinkan.');
        }
    }
}
