<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShoppyKartController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AdminPasswordController;


Route::get('/admin-access', [AdminPasswordController::class, 'showForm'])->name('admin.password.form');
Route::post('/admin-access', [AdminPasswordController::class, 'verify'])->name('admin.password.verify');

Route::middleware('admin.password')->group(function () {
Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
Route::get('/about', function () { return view('about');})->name('about');

Route::get('/category/form',[CategoryController::class,'form'])->name('category.form');
Route::post('/category/store',[CategoryController::class,'store'])->name('category.store');
Route::get('/category/show',[CategoryController::class,'show'])->name('category.show');
Route::get('/category/delete/{id}',[CategoryController::class,'delete'])->name('category.delete');
Route::get('/category/edit/{id}',[CategoryController::class,'edit'])->name('category.edit');
Route::post('/category/update/{id}',[CategoryController::class,'update'])->name('category.update');

Route::get('/product/form',[ProductController::class,'form'])->name('product.form');
Route::post('/product/store',[ProductController::class,'store'])->name('product.store');
Route::get('/product/show',[ProductController::class,'show'])->name('product.show');
Route::get('product/edit/{id}',[ProductController::class,'edit'])->name('product.edit');
Route::get('product/delete/{id}',[ProductController::class,'delete'])->name('product.delete');
Route::post('product/update/{id}',[ProductController::class,'update'])->name('product.update');

Route::get('/checkout',[CheckoutController::class, 'form'])->name('checkout.form');
Route::post('/checkout/store',[CheckoutController::class, 'store'])->name('checkout.store');
Route::get('checkout/show',[CheckoutController::class, 'show'])->name('checkout.show');
Route::get('/checkout/edit/{id}',[CheckoutController::class,'edit'])->name('checkout.edit');
Route::get('/checkout/delete/{id}',[CheckoutController::class,'delete'])->name('checkout.delete');
Route::post('/checkout/update/{id}',[CheckoutController::class,'update'])->name('checkout.update');

Route::get('/order-products', [OrderProductController::class, 'show'])->name('order-products.show');
});
Route::get('/', [ShoppyKartController::class, 'index'])->name('home');
Route::get('/category/{type}',[ShoppyKartController::class,'category'])->name('category.filter');
Route::get('/product/details/{id}', [ShoppyKartController::class, 'details'])->name('product.details');

Route::post('/cart/add',[SessionController::class, 'store'])->name('cart.add');
Route::get('/cart',[SessionController::class, 'show'])->name('cart.page');
Route::post('cart/update/{id}',[SessionController::class, 'update'])->name('cart.update');
Route::get('cart/delete/{id}',[SessionController::class, 'delete'])->name('cart.delete');

Route::get('/search',[SearchController::class,'index'])->name('search');


Route::get('/auth/signup',[AuthController::class,'signup'])->name('auth.signup');
Route::post('/register',[AuthController::class,'register'])->name('register');
Route::get('/auth/login',[AuthController::class,'login'])->name('auth.login');
Route::post('/signin',[AuthController::class,'signin'])->name('signin');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'dashboard'])->name('profile');
});

Route::middleware('auth')->group(function () {
    Route::post('/wishlist/toggle/{product_id}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist', [WishlistController::class, 'show'])->name('wishlist.show');
});






