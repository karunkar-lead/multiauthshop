<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ImportController as AdminImportController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Shop\ProductController as ShopProductController;
use App\Http\Controllers\Shop\OrderController as ShopOrderController;

Route::get('/', function () {
    return view('welcome');
});

// Admin Auth
Route::get('admin/login', [AdminAuthController::class,'showLogin'])->name('admin.login');
Route::post('admin/login', [AdminAuthController::class,'login']);
Route::get('admin/register', [AdminAuthController::class,'showRegister'])->name('admin.register');
Route::post('admin/register', [AdminAuthController::class,'register']);
Route::post('admin/logout', [AdminAuthController::class,'logout'])->name('admin.logout');

// Admin protected
Route::middleware('auth.admin')->prefix('admin')->name('admin.')->group(function(){
    Route::get('dashboard',  [AdminAuthController::class,'dashboard'])->name('dashboard');
    // Route::resource('products', AdminProductController::class);
    Route::get('products',[AdminProductController::class, 'index'])->name('products.index');
    Route::get('products/create',[AdminProductController::class, 'create'])->name('products.create');
    Route::get('products/edit/{id}',[AdminProductController::class, 'edit'])->name('products.edit');
    Route::post('products/update',[AdminProductController::class, 'update'])->name('products.update');
    Route::delete('products/delete/{id}',[AdminProductController::class, 'destroy'])->name('products.delete');
    Route::get('import', [AdminImportController::class,'show'])->name('import.show');
    Route::post('import', [AdminImportController::class,'upload'])->name('import.upload');
    Route::get('import/status/{batchId}', [AdminImportController::class,'status'])->name('import.status');
    Route::get('/product/sample', [AdminImportController::class, 'downloadSample'])->name('products.sample');

    Route::resource('orders', AdminOrderController::class)->only(['index','show','update']);
});

// Customer Auth
Route::get('customer/login', [CustomerAuthController::class,'showLogin'])->name('customer.login');
Route::post('customer/login', [CustomerAuthController::class,'login']);
Route::get('customer/register', [CustomerAuthController::class,'showRegister'])->name('customer.register');
Route::post('customer/register', [CustomerAuthController::class,'register']);
Route::post('customer/logout', [CustomerAuthController::class,'logout'])->name('customer.logout');

// Shop
Route::get('products', [ShopProductController::class,'index'])->name('products.index');
Route::get('/products/{id}', [ShopProductController::class, 'show'])->name('products.show');

Route::middleware('auth.customer')->group(function(){
    Route::get('orders', [ShopOrderController::class, 'index'])->name('orders.index');
    Route::post('orders', [ShopOrderController::class,'store'])->name('orders.store');
    Route::get('orders/{order}', [ShopOrderController::class,'show'])->name('orders.show');
});