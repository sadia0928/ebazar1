<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

// Route for checkout page
Route::get('/checkout', function () {
    return view('frontend.checkout');
})->name('frontend.checkout');


// Homeoage and other frontend routes
Route::get('/', function () {
    return view('frontend.home');
})->name('frontend.home');
Route::get('/shop', function () {
    return view('frontend.shop');
})->name('frontend.shop');
Route::get('/about', function () {
    return view('frontend.about');
})->name('frontend.about');
Route::get('/contact', function () {
    return view('frontend.contact');
})->name('frontend.contact');
Route::get('/search', [SearchController::class, 'search'])->name('frontend.search');
Route::get('/category/{slug}', [App\Http\Controllers\Frontend\CategoryController::class, 'show'])->name('frontend.category');
Route::get('/cart', function () {
    return view('frontend.cart');
})->name('frontend.cart');

// Product page
Route::get('/product', function () {
    $product = (object) [
        'name' => 'Chinese Cabbage',
        'price' => 17.28,
        'old_price' => 20.00,
        'brand' => 'Local Farm',
        'image' => 'chinese-cabbage.jpg',
        'category' => 'Vegetables',
        'tags' => 'Vegetables, Healthy, Chinese Cabbage, Green Cabbage',
    ];
    $relatedProducts = [];
    return view('frontend.product', compact('product', 'relatedProducts'));
})->name('frontend.product');

Auth::routes();

Route::get('/home', [App\Http\Controllers\DashboardController::class, 'index'])->name('home');
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

// Dashboard section routes
Route::get('/dashboard/dashboard', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('dashboard.overview');
Route::get('/dashboard/categories', [App\Http\Controllers\DashboardController::class, 'categories'])->name('dashboard.categories');
Route::get('/dashboard/products', [App\Http\Controllers\DashboardController::class, 'products'])->name('dashboard.products');
Route::get('/dashboard/customers', [App\Http\Controllers\DashboardController::class, 'customers'])->name('dashboard.customers');
Route::get('/dashboard/orders', [App\Http\Controllers\DashboardController::class, 'orders'])->name('dashboard.orders');
Route::get('/dashboard/settings', [App\Http\Controllers\DashboardController::class, 'settings'])->name('dashboard.settings');

// AJAX route for dynamic content loading
Route::get('/dashboard/{section}', [App\Http\Controllers\DashboardController::class, 'getSection'])->name('dashboard.section');

// Settings routes
Route::get('/settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');

// Admin routes with middleware protection
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class);
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
    Route::resource('settings', \App\Http\Controllers\Admin\SettingsController::class);

    // Additional admin routes for AJAX
    Route::get('categories-active', [\App\Http\Controllers\Admin\CategoryController::class, 'categoriesActive'])->name('categories.active');
    Route::patch('categories/{id}/status', [\App\Http\Controllers\Admin\CategoryController::class, 'statusUpdate'])->name('categories.status');
    Route::patch('products/{product}/status', [\App\Http\Controllers\Admin\ProductController::class, 'statusUpdate'])->name('products.status');
    Route::patch('customers/{id}/status', [\App\Http\Controllers\Admin\CustomerController::class, 'statusUpdate'])->name('customers.status');
    Route::patch('orders/{id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'statusUpdate'])->name('orders.status');
});
