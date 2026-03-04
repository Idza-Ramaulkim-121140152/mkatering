<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MerchantProfile;
use App\Models\CustomerProfile;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Invoice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Merchant 1 ─────────────────────────────────────────
        $merchantUser1 = User::create([
            'name'     => 'Admin Dapur Ibu',
            'email'    => 'merchant1@example.com',
            'password' => Hash::make('password'),
            'role'     => 'merchant',
        ]);

        $merchant1 = MerchantProfile::create([
            'user_id'      => $merchantUser1->id,
            'company_name' => 'Dapur Ibu Catering',
            'address'      => 'Jl. Mawar No. 12, Menteng',
            'city'         => 'Jakarta',
            'phone'        => '021-5551234',
            'description'  => 'Katering nasi box dengan cita rasa rumahan. Berpengalaman melayani perusahaan sejak 2010.',
            'food_type'    => 'Nasi Box',
            'is_open'      => true,
        ]);

        Menu::insert([
            [
                'merchant_profile_id' => $merchant1->id,
                'name'                => 'Nasi Ayam Bakar',
                'description'         => 'Nasi putih dengan ayam bakar bumbu rempah, lalapan, dan sambal petis.',
                'price'               => 28000,
                'category'            => 'paket',
                'min_order'           => 10,
                'is_available'        => true,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'merchant_profile_id' => $merchant1->id,
                'name'                => 'Nasi Gudeg Campuran',
                'description'         => 'Nasi putih dengan gudeg, ayam, telur, dan krecek. Khas Yogyakarta.',
                'price'               => 30000,
                'category'            => 'paket',
                'min_order'           => 10,
                'is_available'        => true,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'merchant_profile_id' => $merchant1->id,
                'name'                => 'Air Mineral 600ml',
                'description'         => 'Air mineral dalam kemasan botol 600ml.',
                'price'               => 5000,
                'category'            => 'minuman',
                'min_order'           => 10,
                'is_available'        => true,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
        ]);

        // ── Merchant 2 ─────────────────────────────────────────
        $merchantUser2 = User::create([
            'name'     => 'Admin Seafood Express',
            'email'    => 'merchant2@example.com',
            'password' => Hash::make('password'),
            'role'     => 'merchant',
        ]);

        $merchant2 = MerchantProfile::create([
            'user_id'      => $merchantUser2->id,
            'company_name' => 'Seafood Express Catering',
            'address'      => 'Jl. Bahari No. 88, Pluit',
            'city'         => 'Jakarta',
            'phone'        => '021-6667890',
            'description'  => 'Spesialis katering seafood segar untuk lingkungan perkantoran.',
            'food_type'    => 'Seafood',
            'is_open'      => true,
        ]);

        Menu::insert([
            [
                'merchant_profile_id' => $merchant2->id,
                'name'                => 'Nasi Ikan Bakar',
                'description'         => 'Nasi putih dengan ikan bakar bumbu kecap, lalap dan sambal.',
                'price'               => 35000,
                'category'            => 'paket',
                'min_order'           => 10,
                'is_available'        => true,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'merchant_profile_id' => $merchant2->id,
                'name'                => 'Nasi Udang Goreng Saus Tiram',
                'description'         => 'Nasi dengan udang besar goreng saus tiram, sayur, dan kerupuk.',
                'price'               => 40000,
                'category'            => 'paket',
                'min_order'           => 10,
                'is_available'        => true,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
        ]);

        // ── Merchant 3 ─────────────────────────────────────────
        $merchantUser3 = User::create([
            'name'     => 'Admin Green Veggie',
            'email'    => 'merchant3@example.com',
            'password' => Hash::make('password'),
            'role'     => 'merchant',
        ]);

        $merchant3 = MerchantProfile::create([
            'user_id'      => $merchantUser3->id,
            'company_name' => 'Green Veggie Catering',
            'address'      => 'Jl. Citraland Blok C5 No. 2',
            'city'         => 'Surabaya',
            'phone'        => '031-7778899',
            'description'  => 'Katering vegetarian dan vegan, menyajikan menu sehat tanpa daging.',
            'food_type'    => 'Vegetarian',
            'is_open'      => true,
        ]);

        Menu::insert([
            [
                'merchant_profile_id' => $merchant3->id,
                'name'                => 'Nasi Tempeh Orek',
                'description'         => 'Nasi dengan tempe orek manis pedas, sayur bening, dan buah.',
                'price'               => 22000,
                'category'            => 'paket',
                'min_order'           => 15,
                'is_available'        => true,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'merchant_profile_id' => $merchant3->id,
                'name'                => 'Salad Bowl Quinoa',
                'description'         => 'Quinoa dengan mixed greens, tomat cherry, alpukat, dan dressing lemon.',
                'price'               => 38000,
                'category'            => 'makanan',
                'min_order'           => 5,
                'is_available'        => true,
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
        ]);

        // ── Customer 1 ─────────────────────────────────────────
        $customerUser1 = User::create([
            'name'     => 'HR Manager PT Maju',
            'email'    => 'customer1@example.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
        ]);

        $customer1 = CustomerProfile::create([
            'user_id'        => $customerUser1->id,
            'company_name'   => 'PT Maju Bersama',
            'address'        => 'Gedung Menara Sudirman Lt. 12, Jl. Sudirman No. 1',
            'city'           => 'Jakarta',
            'phone'          => '021-3334567',
            'pic_name'       => 'Sari Dewi',
            'employee_count' => 120,
        ]);

        // ── Customer 2 ─────────────────────────────────────────
        $customerUser2 = User::create([
            'name'     => 'Admin Kantor Gemilang',
            'email'    => 'customer2@example.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
        ]);

        CustomerProfile::create([
            'user_id'        => $customerUser2->id,
            'company_name'   => 'CV Gemilang Abadi',
            'address'        => 'Ruko Perkantoran Blok A No. 7, Jl. Ahmad Yani',
            'city'           => 'Surabaya',
            'phone'          => '031-9990123',
            'pic_name'       => 'Budi Santoso',
            'employee_count' => 45,
        ]);

        // ── Sample Order ───────────────────────────────────────
        $sampleMenus = $merchant1->menus()->take(2)->get();

        $order = Order::create([
            'order_number'        => Order::generateOrderNumber(),
            'customer_profile_id' => $customer1->id,
            'merchant_profile_id' => $merchant1->id,
            'delivery_date'       => Carbon::tomorrow()->addDays(3),
            'delivery_address'    => $customer1->address,
            'notes'               => 'Tolong tambahkan sendok dan garpu ya.',
            'subtotal'            => 0,
            'tax'                 => 0,
            'total'               => 0,
            'status'              => 'confirmed',
        ]);

        $subtotal = 0;
        foreach ($sampleMenus as $menu) {
            $qty  = 50;
            $sub  = $menu->price * $qty;
            $subtotal += $sub;
            OrderItem::create([
                'order_id'   => $order->id,
                'menu_id'    => $menu->id,
                'menu_name'  => $menu->name,
                'unit_price' => $menu->price,
                'quantity'   => $qty,
                'subtotal'   => $sub,
            ]);
        }

        $tax   = $subtotal * 0.11;
        $total = $subtotal + $tax;
        $order->update(['subtotal' => $subtotal, 'tax' => $tax, 'total' => $total]);

        Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'order_id'       => $order->id,
            'issued_date'    => today(),
            'due_date'       => today()->addDays(7),
            'amount'         => $total,
            'status'         => 'unpaid',
        ]);
    }
}

