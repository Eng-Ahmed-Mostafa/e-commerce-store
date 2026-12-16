<?php

use App\Livewire\Users\Cart;
use App\Livewire\Users\Checkout;
use App\Livewire\Users\Confirmation;
use App\Livewire\Users\Dashboard\Addresses;
use App\Livewire\Users\Dashboard\Orders;
use App\Livewire\Users\Dashboard\OrderShow;
use App\Livewire\Users\Dashboard\Index;
use App\Livewire\Users\Home;
use App\Livewire\Users\Shop;
use App\Livewire\Users\Details;
use App\Livewire\Users\Favorites;
use App\Livewire\Pages\StorePage;

use Illuminate\Support\Facades\Route;

Route::get('/',Home::class)->name('home');

Route::get('shop',Shop::class)->name('shop');
Route::get('details/{product}',Details::class)->name('details');
Route::get('cart',Cart::class)->name('cart');
Route::get('favorites',Favorites::class)->name('favorites');

// Store information pages, linked from the header, footer and checkout.
Route::get('about',StorePage::class)->name('about');
Route::get('contact',StorePage::class)->name('contact');
Route::get('privacy',StorePage::class)->name('privacy');
Route::get('terms',StorePage::class)->name('terms');

// Everything below belongs to the signed-in customer: these pages read the
// current user's cart, orders and delivery details.
Route::middleware(['auth'])->group(function() {
    Route::get('user/checkout',Checkout::class)->name('user.checkout');
    Route::get('confirmation', Confirmation::class)->name('confirmation');

    Route::get('addresses',Addresses::class)->name('addresses');
    Route::get('orders',Orders::class)->name('orders');
    // Named orders.detail: the mobile API already owns the name orders.show.
    Route::get('orders/{order}',OrderShow::class)->name('orders.detail');
    Route::get('dashboard',Index::class)->name('dashboard');
});