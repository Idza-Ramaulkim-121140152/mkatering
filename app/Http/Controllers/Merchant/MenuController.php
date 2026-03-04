<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $merchant = Auth::user()->merchantProfile;

        if (!$merchant) {
            return redirect()->route('merchant.profile.edit')->with('info', 'Lengkapi profil Anda terlebih dahulu.');
        }

        $menus = $merchant->menus()->latest()->paginate(10);
        return view('merchant.menu.index', compact('menus', 'merchant'));
    }

    public function create()
    {
        return view('merchant.menu.create');
    }

    public function store(Request $request)
    {
        $merchant = Auth::user()->merchantProfile;

        if (!$merchant) {
            return redirect()->route('merchant.profile.edit')->with('info', 'Lengkapi profil Anda terlebih dahulu.');
        }

        $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'required|string',
            'price'        => 'required|numeric|min:0',
            'category'     => 'required|in:makanan,minuman,paket',
            'min_order'    => 'required|integer|min:1',
            'photo'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_available' => 'nullable',
        ]);

        $data = $request->only(['name', 'description', 'price', 'category', 'min_order']);
        $data['merchant_profile_id'] = $merchant->id;
        $data['is_available'] = $request->has('is_available');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        Menu::create($data);

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $this->authorizeMenu($menu);
        return view('merchant.menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $this->authorizeMenu($menu);

        $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'required|string',
            'price'        => 'required|numeric|min:0',
            'category'     => 'required|in:makanan,minuman,paket',
            'min_order'    => 'required|integer|min:1',
            'photo'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'description', 'price', 'category', 'min_order']);
        $data['is_available'] = $request->has('is_available');

        if ($request->hasFile('photo')) {
            if ($menu->photo) {
                Storage::disk('public')->delete($menu->photo);
            }
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $this->authorizeMenu($menu);

        if ($menu->photo) {
            Storage::disk('public')->delete($menu->photo);
        }

        $menu->delete();

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function authorizeMenu(Menu $menu)
    {
        $merchant = Auth::user()->merchantProfile;

        if (!$merchant || $menu->merchant_profile_id !== $merchant->id) {
            abort(403, 'Akses tidak diizinkan.');
        }
    }
}
