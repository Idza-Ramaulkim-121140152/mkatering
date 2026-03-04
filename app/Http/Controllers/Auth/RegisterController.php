<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MerchantProfile;
use App\Models\CustomerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showMerchantForm()
    {
        return view('auth.register-merchant');
    }

    public function showCustomerForm()
    {
        return view('auth.register-customer');
    }

    public function registerMerchant(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => ['required', 'confirmed', Password::min(8)],
            'company_name' => 'required|string|max:255',
            'address'      => 'required|string',
            'city'         => 'required|string|max:100',
            'phone'        => 'required|string|max:20',
            'description'  => 'nullable|string',
            'food_type'    => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'merchant',
        ]);

        MerchantProfile::create([
            'user_id'      => $user->id,
            'company_name' => $request->company_name,
            'address'      => $request->address,
            'city'         => $request->city,
            'phone'        => $request->phone,
            'description'  => $request->description,
            'food_type'    => $request->food_type,
        ]);

        Auth::login($user);

        return redirect()->route('merchant.dashboard')->with('success', 'Selamat datang di Marketplace Katering!');
    }

    public function registerCustomer(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => ['required', 'confirmed', Password::min(8)],
            'company_name'   => 'required|string|max:255',
            'address'        => 'required|string',
            'city'           => 'required|string|max:100',
            'phone'          => 'required|string|max:20',
            'pic_name'       => 'nullable|string|max:255',
            'employee_count' => 'nullable|integer|min:0',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'customer',
        ]);

        CustomerProfile::create([
            'user_id'        => $user->id,
            'company_name'   => $request->company_name,
            'address'        => $request->address,
            'city'           => $request->city,
            'phone'          => $request->phone,
            'pic_name'       => $request->pic_name,
            'employee_count' => $request->employee_count ?? 0,
        ]);

        Auth::login($user);

        return redirect()->route('customer.dashboard')->with('success', 'Selamat datang di Marketplace Katering!');
    }
}
