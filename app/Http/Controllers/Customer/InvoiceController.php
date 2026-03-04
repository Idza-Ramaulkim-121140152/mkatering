<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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

    public function uploadProof(Request $request, Invoice $invoice)
    {
        $customer = Auth::user()->customerProfile;
        $this->authorizeInvoice($invoice, $customer);

        if (!in_array($invoice->status, ['unpaid', 'overdue'])) {
            return back()->with('proof_error', 'Bukti pembayaran hanya bisa diunggah untuk invoice yang belum dibayar.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ], [
            'payment_proof.required' => 'Silakan pilih file bukti pembayaran.',
            'payment_proof.mimes'    => 'File harus berupa gambar (JPEG, PNG, JPG).',
            'payment_proof.max'      => 'Ukuran file maksimal 4MB.',
        ]);

        if ($invoice->payment_proof) {
            Storage::disk('public')->delete($invoice->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $invoice->update([
            'payment_proof' => $path,
            'status'        => 'waiting_confirmation',
        ]);

        return back()->with('proof_success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi dari katering.');
    }

    private function authorizeInvoice(Invoice $invoice, $customer)
    {
        if (!$customer || $invoice->order->customer_profile_id !== $customer->id) {
            abort(403, 'Akses tidak diizinkan.');
        }
    }
}
