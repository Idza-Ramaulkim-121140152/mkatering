<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $merchant = Auth::user()->merchantProfile;

        $query = $merchant->orders()
            ->with(['customerProfile.user', 'orderItems', 'invoice'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('merchant.order.index', compact('orders', 'merchant'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['customerProfile.user', 'orderItems.menu', 'invoice']);
        return view('merchant.order.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        $request->validate([
            'status' => 'required|in:confirmed,preparing,delivered,cancelled',
        ]);

        // Block delivered if invoice not yet paid
        if ($request->status === 'delivered' && $order->invoice) {
            if (!in_array($order->invoice->status, ['paid'])) {
                return back()->with('error', 'Pesanan tidak dapat ditandai terkirim karena pembayaran belum dikonfirmasi. Konfirmasi pembayaran terlebih dahulu.');
            }
        }

        $order->update(['status' => $request->status]);

        // Update invoice status if order delivered
        if ($request->status === 'delivered' && $order->invoice) {
            if ($order->invoice->status === 'unpaid' && $order->invoice->due_date < today()) {
                $order->invoice->update(['status' => 'overdue']);
            }
        }

        if ($request->status === 'cancelled' && $order->invoice) {
            $order->invoice->delete();
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    private function authorizeOrder(Order $order)
    {
        $merchant = Auth::user()->merchantProfile;
        if (!$merchant || $order->merchant_profile_id !== $merchant->id) {
            abort(403, 'Akses tidak diizinkan.');
        }
    }
}
