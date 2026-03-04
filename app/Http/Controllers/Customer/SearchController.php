<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\MerchantProfile;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = MerchantProfile::with('user')->where('is_open', true);

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('company_name', 'like', '%' . $keyword . '%')
                  ->orWhere('food_type', 'like', '%' . $keyword . '%')
                  ->orWhere('description', 'like', '%' . $keyword . '%');
            });
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('food_type')) {
            $query->where('food_type', 'like', '%' . $request->food_type . '%');
        }

        $merchants = $query->paginate(12)->withQueryString();

        $cities = MerchantProfile::where('is_open', true)
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $foodTypes = MerchantProfile::where('is_open', true)
            ->whereNotNull('food_type')
            ->distinct()
            ->orderBy('food_type')
            ->pluck('food_type');

        return view('customer.search', compact('merchants', 'cities', 'foodTypes'));
    }

    public function show($slug)
    {
        $merchant = MerchantProfile::with(['menus' => function ($q) {
            $q->where('is_available', true);
        }])->where('slug', $slug)->firstOrFail();

        $menus = $merchant->menus->groupBy('category');

        return view('customer.merchant-detail', compact('merchant', 'menus'));
    }
}
