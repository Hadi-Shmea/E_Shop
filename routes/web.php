<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('shop');
});

Route::get('/shop', fn () => view('vue-app', ['page' => 'shop']))->name('shop');
Route::get('/products/{id}', fn ($id) => view('vue-app', ['page' => 'product', 'productId' => $id]))->name('products.show');

Route::middleware([
    'auth',
    config('jetstream.auth_session'),
])->group(function () {
    Route::get('/dashboard', function () {
        return view('vue-app', ['page' => 'admin-dashboard']);
    })->name('dashboard');

    Route::get('/cart', fn () => view('vue-app', ['page' => 'cart']))->name('cart');
    Route::get('/checkout', fn () => view('vue-app', ['page' => 'checkout']))->name('checkout');
    Route::get('/orders', fn () => view('vue-app', ['page' => 'orders']))->name('orders');
    Route::get('/admin/products', fn () => view('vue-app', ['page' => 'admin-products']))->name('admin.products');
    Route::get('/admin/products/create', fn () => view('vue-app', ['page' => 'admin-product-create']))->name('admin.products.create');
    Route::get('/admin/customers', fn () => view('vue-app', ['page' => 'admin-customers']))->name('admin.customers');
    Route::view('/api-tester', 'api-tester')->name('api.tester');
});
