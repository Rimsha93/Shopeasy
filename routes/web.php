<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginRegisterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ContactController;

// Frontend Routes (Public)
Route::get('/', [FrontendController::class, 'home'])->name('frontend.home');
Route::get('/about', [FrontendController::class, 'about'])->name('frontend.about');
Route::get('/contact', [FrontendController::class, 'contact'])->name('frontend.contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/tech', [FrontendController::class, 'tech'])->name('frontend.tech');
Route::get('/fashion', [FrontendController::class, 'fashion'])->name('frontend.fashion');
Route::get('/kitchenware', [FrontendController::class, 'kitchenware'])->name('frontend.kitchenware');
Route::get('/product/{id}', [FrontendController::class, 'product'])->name('frontend.product');
Route::get('/search', [FrontendController::class, 'search'])->name('frontend.search');

// Policy Pages
Route::get('/faqs', [FrontendController::class, 'faqs'])->name('frontend.faqs');
Route::get('/shipping-policy', [FrontendController::class, 'shippingPolicy'])->name('frontend.shipping-policy');
Route::get('/returns-refunds', [FrontendController::class, 'returnsRefunds'])->name('frontend.returns-refunds');
Route::get('/privacy-policy', [FrontendController::class, 'privacyPolicy'])->name('frontend.privacy-policy');

// Authentication Routes
Route::controller(LoginRegisterController::class)->group(function() {
    Route::get('/register', 'register')->name('register');
    Route::post('/store', 'store')->name('store');
    Route::get('/login', 'login')->name('login');
    Route::post('/authenticate', 'authenticate')->name('authenticate');
    Route::get('/home', 'home')->name('home');
    Route::post('/logout', 'logout')->name('logout');
});

// Admin Routes (Protected)
Route::middleware('auth')->group(function() {
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
});

// Legacy routes (for backward compatibility)
Route::get('/index', [FrontendController::class, 'home'])->name('frontend.products');
Route::get('/wishlist', function() {
    return view('wishlist');
})->name('wishlist');

Route::get('/cart', function() {
    return view('cart');
})->name('cart');

// Alias routes for admin panel compatibility
Route::get('/admin/tech', [FrontendController::class, 'tech'])->name('tech');
Route::get('/admin/fashion', [FrontendController::class, 'fashion'])->name('fashion');
Route::get('/admin/kitchenware', [FrontendController::class, 'kitchenware'])->name('kitchenware');