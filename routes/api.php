<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JWTAuthController;
use App\Http\Controllers\Api\User\OrderController as UserOrderController;



Route::post('register', [JWTAuthController::class, 'register']);
Route::post('login', [JWTAuthController::class, 'login']);

// Paymob posts the transaction callback here without a JWT, so it must stay
// outside the JwtMiddleware group; the callback authenticates the request with
// the HMAC signature instead.
Route::post('paymob/callback', [UserOrderController::class, 'paymentCallback']);

Route::middleware(['JwtMiddleware'])->group(function () {
    Route::get('user', [JWTAuthController::class, 'getUser']);
    Route::post('logout', [JWTAuthController::class, 'logout']);
    require __DIR__.'/apiAdmin.php';
    require __DIR__.'/apiUser.php';
});

