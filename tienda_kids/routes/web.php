<?php

use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('shop');
Route::get('/categoria/{slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/prodotto/{slug}', [ShopController::class, 'product'])->name('shop.product');

Route::get('/carrello', [CartController::class, 'index'])->name('cart');
Route::post('/carrello/aggiungi/{productId}', [CartController::class, 'add'])->name('cart.add');
Route::post('/carrello/rimuovi/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/carrello/aggiorna/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::get('/carrello/count', [CartController::class, 'count'])->name('cart.count');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
