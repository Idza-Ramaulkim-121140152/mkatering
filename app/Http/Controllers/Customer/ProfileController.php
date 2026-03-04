<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CustomerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $customer = Auth::user()->customerProfile;
        return view('customer.profile.edit', compact('customer'));
    }

    public function update(Request $request)
    {
        $customer = Auth::user()->customerProfile;

        $request->validate([
            'company_name'   => 'required|string|max:255',
            'address'        => 'required|string',
            'city'           => 'required|string|max:100',
            'phone'          => 'required|string|max:20',
            'pic_name'       => 'nullable|string|max:255',
            'employee_count' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['company_name', 'address', 'city', 'phone', 'pic_name', 'employee_count']);

        if ($customer) {
            $customer->update($data);
        } else {
            $data['user_id'] = Auth::id();
            CustomerProfile::create($data);
        }

        return redirect()->route('customer.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
