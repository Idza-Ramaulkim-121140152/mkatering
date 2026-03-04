<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\MerchantProfile;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Show checkout form
    public function checkout(Request $request, $merchantSlug)
    {
        $merchant = MerchantProfile::where('slug', $merchantSlug)
            ->where('is_open', true)
            ->firstOrFail();

        $customer = Auth::user()->customerProfile;

        if (!$customer) {
            return redirect()->route('customer.profile.edit')->with('info', 'Lengkapi profil kantor Anda sebelum memesan.');
        }

        // Get cart from session
        $cart = session()->get('cart_' . $merchant->id, []);
        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $menuId => $qty) {
            $menu = Menu::find($menuId);
            if ($menu && $menu->is_available) {
                $itemSubtotal = $menu->price * $qty;
                $cartItems[] = [
                    'menu'     => $menu,
                    'quantity' => $qty,
                    'subtotal' => $itemSubtotal,
                ];
                $subtotal += $itemSubtotal;
            }
        }

        if (empty($cartItems)) {
            return redirect()->route('customer.search.merchant', $merchantSlug)
                ->with('info', 'Keranjang belanja kosong. Silakan pilih menu terlebih dahulu.');
        }

        $tax   = $subtotal * 0.11; // PPN 11%
        $total = $subtotal + $tax;

        return view('customer.order.checkout', compact('merchant', 'customer', 'cartItems', 'subtotal', 'tax', 'total'));
    }

    // Add item to cart
    public function addToCart(Request $request)
    {
        $request->validate([
            'menu_id'     => 'required|exists:menus,id',
            'quantity'    => 'required|integer|min:1',
            'merchant_id' => 'required|exists:merchant_profiles,id',
        ]);

        $menu     = Menu::findOrFail($request->menu_id);
        $merchant = MerchantProfile::findOrFail($request->merchant_id);

        $cartKey = 'cart_' . $merchant->id;
        $cart    = session()->get($cartKey, []);

        $cart[$menu->id] = ($cart[$menu->id] ?? 0) + $request->quantity;

        session()->put($cartKey, $cart);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan ke keranjang.',
            'count'   => array_sum($cart),
        ]);
    }

    // Update cart item
    public function updateCart(Request $request)
    {
        $request->validate([
            'menu_id'     => 'required',
            'quantity'    => 'required|integer|min:0',
            'merchant_id' => 'required',
        ]);

        $cartKey = 'cart_' . $request->merchant_id;
        $cart    = session()->get($cartKey, []);

        if ($request->quantity <= 0) {
            unset($cart[$request->menu_id]);
        } else {
            $cart[$request->menu_id] = $request->quantity;
        }

        session()->put($cartKey, $cart);

        return response()->json(['success' => true]);
    }

    // Place order
    public function store(Request $request)
    {
        $customer = Auth::user()->customerProfile;

        if (!$customer) {
            return redirect()->route('customer.profile.edit')->with('info', 'Lengkapi profil kantor Anda sebelum memesan.');
        }

        $request->validate([
            'merchant_id'      => 'required|exists:merchant_profiles,id',
            'delivery_date'    => 'required|date|after_or_equal:tomorrow',
            'delivery_address' => 'required|string',
            'notes'            => 'nullable|string|max:500',
        ], [
            'delivery_date.after_or_equal' => 'Tanggal pengiriman minimal besok.',
        ]);

        $merchant = MerchantProfile::findOrFail($request->merchant_id);
        $cartKey  = 'cart_' . $merchant->id;
        $cart     = session()->get($cartKey, []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja kosong.');
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $items    = [];

            foreach ($cart as $menuId => $qty) {
                $menu = Menu::find($menuId);
                if ($menu && $menu->is_available) {
                    $itemSubtotal = $menu->price * $qty;
                    $subtotal += $itemSubtotal;
                    $items[] = [
                        'menu'          => $menu,
                        'quantity'      => $qty,
                        'unit_price'    => $menu->price,
                        'subtotal'      => $itemSubtotal,
                    ];
                }
            }

            $tax   = $subtotal * 0.11;
            $total = $subtotal + $tax;

            $order = Order::create([
                'order_number'        => Order::generateOrderNumber(),
                'customer_profile_id' => $customer->id,
                'merchant_profile_id' => $merchant->id,
                'delivery_date'       => $request->delivery_date,
                'delivery_address'    => $request->delivery_address,
                'notes'               => $request->notes,
                'subtotal'            => $subtotal,
                'tax'                 => $tax,
                'total'               => $total,
                'status'              => 'pending',
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'menu_id'    => $item['menu']->id,
                    'menu_name'  => $item['menu']->name,
                    'unit_price' => $item['unit_price'],
                    'quantity'   => $item['quantity'],
                    'subtotal'   => $item['subtotal'],
                ]);
            }

            // Generate Invoice
            Invoice::create([
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'order_id'       => $order->id,
                'issued_date'    => today(),
                'due_date'       => today()->addDays(7),
                'amount'         => $total,
                'status'         => 'unpaid',
            ]);

            session()->forget($cartKey);

            DB::commit();

            return redirect()->route('customer.order.show', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Invoice telah digenerate.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        $customer = Auth::user()->customerProfile;

        $query = $customer->orders()
            ->with(['merchantProfile', 'invoice', 'orderItems'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('customer.order.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $customer = Auth::user()->customerProfile;

        if (!$customer || $order->customer_profile_id !== $customer->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $order->load(['merchantProfile', 'orderItems.menu', 'invoice']);
        return view('customer.order.show', compact('order'));
    }
}
