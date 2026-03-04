<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $merchant = Auth::user()->merchantProfile;

        if (!$merchant) {
            return redirect()->route('merchant.profile.edit')->with('info', 'Lengkapi profil merchant Anda terlebih dahulu.');
        }

        $stats = [
            'total_menus'    => $merchant->menus()->count(),
            'total_orders'   => $merchant->orders()->count(),
            'pending_orders' => $merchant->orders()->where('status', 'pending')->count(),
            'total_revenue'  => $merchant->orders()->whereIn('status', ['confirmed', 'preparing', 'delivered'])->sum('total'),
        ];

        $recentOrders = $merchant->orders()
            ->with('customerProfile.user')
            ->latest()
            ->take(5)
            ->get();

        return view('merchant.dashboard', compact('merchant', 'stats', 'recentOrders'));
    }
}
