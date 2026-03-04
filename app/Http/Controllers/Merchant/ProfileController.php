<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\MerchantProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $merchant = Auth::user()->merchantProfile;
        return view('merchant.profile.edit', compact('merchant'));
    }

    public function update(Request $request)
    {
        $merchant = Auth::user()->merchantProfile;

        $request->validate([
            'company_name'        => 'required|string|max:255',
            'address'             => 'required|string',
            'city'                => 'required|string|max:100',
            'phone'               => 'required|string|max:20',
            'description'         => 'nullable|string',
            'food_type'           => 'nullable|string|max:100',
            'logo'                => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_open'             => 'nullable|boolean',
            'bank_name'           => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name'   => 'nullable|string|max:255',
        ]);

        $data = $request->only([
            'company_name', 'address', 'city', 'phone', 'description',
            'food_type', 'bank_name', 'bank_account_number', 'bank_account_name',
        ]);
        $data['is_open'] = $request->boolean('is_open', true);

        if ($request->hasFile('logo')) {
            if ($merchant && $merchant->logo) {
                Storage::disk('public')->delete($merchant->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($merchant) {
            $merchant->update($data);
        } else {
            $data['user_id'] = Auth::id();
            MerchantProfile::create($data);
        }

        return redirect()->route('merchant.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
