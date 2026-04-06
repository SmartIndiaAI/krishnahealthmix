<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

// Storefront Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop & Products
Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('products.show');

// Static Content
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Support Pages
Route::get('/faq', function () { return view('support.faq'); })->name('support.faq');
Route::get('/shipping-policy', function () { return view('support.shipping'); })->name('support.shipping');
Route::get('/return-policy', function () { return view('support.return'); })->name('support.return');
Route::get('/privacy-policy', function () { return view('support.privacy'); })->name('support.privacy');
Route::get('/terms-of-service', function () { return view('support.terms'); })->name('support.terms');

Route::post('/contact/send', [HomeController::class, 'contactSubmit'])->name('contact.send');

// Cart Management
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Orders & Checkout (Authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::match(['get', 'post'], '/checkout/callback', [CheckoutController::class, 'callback'])->name('checkout.callback');
    
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/order/{order}', [OrderController::class, 'show'])->name('orders.show');
    
    // Profile Management (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Panel (Protected by admin guard)
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Products Management
    Route::get('/products', [AdminController::class, 'products'])->name('products.index');
    Route::get('/products/create', [AdminController::class, 'productCreate'])->name('products.create');
    Route::post('/products/store', [AdminController::class, 'productStore'])->name('products.store');
    Route::get('/products/edit/{product}', [AdminController::class, 'productEdit'])->name('products.edit');
    Route::put('/products/update/{product}', [AdminController::class, 'productUpdate'])->name('products.update');
    Route::delete('/products/destroy/{product}', [AdminController::class, 'productDestroy'])->name('products.destroy');
    
    // Orders Hub
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
    Route::get('/orders/show/{order}', [AdminController::class, 'orderShow'])->name('orders.show');
    Route::patch('/orders/status/{order}', [AdminController::class, 'orderUpdateStatus'])->name('orders.updateStatus');
    
    // Contact Inquiries
    Route::get('/contacts', [AdminController::class, 'contacts'])->name('contacts.index');
    Route::get('/contacts/show/{contact}', [AdminController::class, 'contactShow'])->name('contacts.show');
    Route::delete('/contacts/destroy/{contact}', [AdminController::class, 'contactDestroy'])->name('contacts.destroy');
    
    // Gateways & Mail Config
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings.index');
    Route::post('/settings/update', [AdminController::class, 'updateSettings'])->name('settings.update');
    
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});

// Admin Portal Entry
Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'postLogin'])->name('admin.login.submit');

// Standard Dashboard Redirect
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
