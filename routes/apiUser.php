<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\User\CartController;
use App\Http\Controllers\Api\User\OrderController;

Route::group(['prefix' => 'cart'], function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add', [CartController::class, 'addItem'])->name('cart.add');
    Route::delete('/remove/{itemId}', [CartController::class, 'removeItem'])->name('cart.remove');
    Route::post('/increment/{itemId}', [CartController::class, 'incrementItemQuantity'])->name('cart.increment');
    Route::post('/decrement/{itemId}', [CartController::class, 'decrementItemQuantity'])->name('cart.decrement');
    Route::post('/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');
});

Route::apiResource('orders',OrderController::class);
Route::get('order/user/last', [OrderController::class, 'lastOrder'])->name('orders.user.last');
Route::get('order/{order}/pay', [OrderController::class, 'pay']);
Route::post('paymob/callback', [OrderController::class, 'paymentCallback']);
