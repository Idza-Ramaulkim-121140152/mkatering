<?php

namespace App\Http\Controllers;

use App\Models\MerchantProfile;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredMerchants = MerchantProfile::with('user')
            ->where('is_open', true)
            ->withCount('menus')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('featuredMerchants'));
    }
}
