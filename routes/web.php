<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Merchant\DashboardController as MerchantDashboard;
use App\Http\Controllers\Merchant\ProfileController as MerchantProfile;
use App\Http\Controllers\Merchant\MenuController as MerchantMenu;
use App\Http\Controllers\Merchant\OrderController as MerchantOrder;
use App\Http\Controllers\Merchant\InvoiceController as MerchantInvoice;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Customer\ProfileController as CustomerProfile;
use App\Http\Controllers\Customer\SearchController as CustomerSearch;
use App\Http\Controllers\Customer\OrderController as CustomerOrder;
use App\Http\Controllers\Customer\InvoiceController as CustomerInvoice;

// ── Public Routes ─────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// ── Authentication ────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');

    Route::get('/register/merchant', [RegisterController::class, 'showMerchantForm'])->name('register.merchant');
    Route::post('/register/merchant', [RegisterController::class, 'registerMerchant'])->name('register.merchant.post');

    Route::get('/register/customer', [RegisterController::class, 'showCustomerForm'])->name('register.customer');
    Route::post('/register/customer', [RegisterController::class, 'registerCustomer'])->name('register.customer.post');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Merchant Portal ────────────────────────────────────────────────────────────
Route::prefix('merchant')->name('merchant.')->middleware(['auth', 'merchant'])->group(function () {
    Route::get('/dashboard', [MerchantDashboard::class, 'index'])->name('dashboard');

    Route::get('/profile', [MerchantProfile::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [MerchantProfile::class, 'update'])->name('profile.update');

    Route::get('/menu', [MerchantMenu::class, 'index'])->name('menu.index');
    Route::get('/menu/create', [MerchantMenu::class, 'create'])->name('menu.create');
    Route::post('/menu', [MerchantMenu::class, 'store'])->name('menu.store');
    Route::get('/menu/{menu}/edit', [MerchantMenu::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{menu}', [MerchantMenu::class, 'update'])->name('menu.update');
    Route::delete('/menu/{menu}', [MerchantMenu::class, 'destroy'])->name('menu.destroy');

    Route::get('/orders', [MerchantOrder::class, 'index'])->name('order.index');
    Route::get('/orders/{order}', [MerchantOrder::class, 'show'])->name('order.show');
    Route::patch('/orders/{order}/status', [MerchantOrder::class, 'updateStatus'])->name('order.update-status');

    Route::get('/invoices', [MerchantInvoice::class, 'index'])->name('invoice.index');
    Route::get('/invoices/{invoice}', [MerchantInvoice::class, 'show'])->name('invoice.show');
    Route::post('/invoices/{invoice}/confirm-payment', [MerchantInvoice::class, 'confirmPayment'])->name('invoice.confirm-payment');
});

// ── Customer Portal ────────────────────────────────────────────────────────────
Route::prefix('customer')->name('customer.')->middleware(['auth', 'customer'])->group(function () {
    Route::get('/dashboard', [CustomerDashboard::class, 'index'])->name('dashboard');

    Route::get('/profile', [CustomerProfile::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [CustomerProfile::class, 'update'])->name('profile.update');

    Route::get('/cari-katering', [CustomerSearch::class, 'index'])->name('search');
    Route::get('/katering/{slug}', [CustomerSearch::class, 'show'])->name('search.merchant');

    Route::post('/cart/add', [CustomerOrder::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [CustomerOrder::class, 'updateCart'])->name('cart.update');

    Route::get('/checkout/{merchantSlug}', [CustomerOrder::class, 'checkout'])->name('order.checkout');
    Route::post('/orders', [CustomerOrder::class, 'store'])->name('order.store');
    Route::get('/orders', [CustomerOrder::class, 'index'])->name('order.index');
    Route::get('/orders/{order}', [CustomerOrder::class, 'show'])->name('order.show');

    Route::get('/invoices', [CustomerInvoice::class, 'index'])->name('invoice.index');
    Route::get('/invoices/{invoice}', [CustomerInvoice::class, 'show'])->name('invoice.show');
    Route::post('/invoices/{invoice}/upload-proof', [CustomerInvoice::class, 'uploadProof'])->name('invoice.upload-proof');
});

