<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $merchant = Auth::user()->merchantProfile;

        $query = Invoice::whereHas('order', fn($q) =>
            $q->where('merchant_profile_id', $merchant->id)
        )->with(['order.customerProfile.user', 'order.orderItems'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->paginate(10)->withQueryString();

        return view('merchant.invoice.index', compact('invoices', 'merchant'));
    }

    public function show(Invoice $invoice)
    {
        $merchant = Auth::user()->merchantProfile;

        if (!$merchant || $invoice->order->merchant_profile_id !== $merchant->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $invoice->load(['order.merchantProfile', 'order.customerProfile.user', 'order.orderItems.menu']);

        return view('merchant.invoice.show', compact('invoice'));
    }

    public function confirmPayment(Invoice $invoice)
    {
        $merchant = Auth::user()->merchantProfile;

        if (!$merchant || $invoice->order->merchant_profile_id !== $merchant->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($invoice->status !== 'waiting_confirmation') {
            return back()->with('error', 'Invoice tidak dalam status menunggu konfirmasi pembayaran.');
        }

        $invoice->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi. Invoice telah ditandai lunas.');
    }
}
