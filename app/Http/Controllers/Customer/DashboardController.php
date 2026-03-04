<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\MerchantProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $customer = Auth::user()->customerProfile;

        $stats = [];

        if ($customer) {
            $stats = [
                'total_orders'   => $customer->orders()->count(),
                'pending_orders' => $customer->orders()->where('status', 'pending')->count(),
                'total_spent'    => $customer->orders()->whereIn('status', ['confirmed', 'preparing', 'delivered'])->sum('total'),
                'unpaid_invoices' => $customer->orders()
                    ->whereHas('invoice', fn($q) => $q->whereIn('status', ['unpaid', 'overdue']))
                    ->count(),
            ];
        }

        $recentOrders = $customer
            ? $customer->orders()->with(['merchantProfile', 'invoice'])->latest()->take(5)->get()
            : collect();

        $featuredMerchants = MerchantProfile::where('is_open', true)->latest()->take(6)->get();

        return view('customer.dashboard', compact('customer', 'stats', 'recentOrders', 'featuredMerchants'));
    }
}
