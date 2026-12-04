<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ColorController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{id}', [ProductController::class, 'show']);

// Protected routes
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('brands',[BrandController::class,'index']);
    Route::get('colors',[ColorController::class,'index']);
    Route::get('categories',[CategoryController::class,'index']);
    Route::post('/orderItems',[OrderItemController::class,'index']);
    Route::get('/cart', [CartItemController::class, 'index']);
    Route::patch('/cart/items/{cartItem}', [CartItemController::class, 'update']);
    Route::delete('/cart/items/{cartItem}', [CartItemController::class, 'destroy']);
    Route::post('/checkout', [OrderItemController::class, 'store']);
    Route::post('/create_products', [ProductController::class, 'store']);
    Route::get('user/customer', [UserController::class, 'index_customers']);
    Route::post('user/search', [UserController::class, 'show_customers'])->name('api.user.show');
    Route::post('storeCartItem',[CartItemController::class,'store']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/admin/customers', [UserController::class, 'index']);
    });