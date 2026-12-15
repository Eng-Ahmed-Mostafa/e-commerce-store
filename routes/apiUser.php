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

// Paying creates a Paymob order and a payment key, so it must not be a GET.
// POST is the route to use; the GET version stays as a deprecated alias so
// older clients keep working.
Route::post('order/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
Route::get('order/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay.legacy');
