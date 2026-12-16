<?php

namespace App\Providers;

use App\Interface\Http\User\Carts\CartInterface;
use App\Interface\Http\User\Wishlists\WishlistInterface;
use App\Interface\Http\User\Wishlists\WishlistRepository;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class RepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Interface\Http\Admin\Categories\CategoryInterface::class,
            \App\Interface\Http\Admin\Categories\CategoryRepository::class
        );
        $this->app->bind(
            \App\Interface\Api\Admin\Categories\CategoryInterface::class,
            \App\Interface\Api\Admin\Categories\CategoryRepository::class
        );
        $this->app->bind(
            \App\Interface\Http\Admin\Brands\BrandInterface::class,
            \App\Interface\Http\Admin\Brands\BrandRepository::class
        );
        $this->app->bind(
            \App\Interface\Api\Admin\Brands\BrandInterface::class,
            \App\Interface\Api\Admin\Brands\BrandRepository::class
        );
        $this->app->bind(
            \App\Interface\Http\Admin\Products\ProductInterface::class,
            \App\Interface\Http\Admin\Products\ProductRepository::class
        );
        $this->app->bind(
            \App\Interface\Api\Admin\Products\ProductInterface::class,
            \App\Interface\Api\Admin\Products\ProductRepository::class
        );
        $this->app->bind(
            \App\Interface\Http\Admin\Coupons\CouponInterface::class,
            \App\Interface\Http\Admin\Coupons\CouponRepository::class
        );
        $this->app->bind(
            \App\Interface\Api\Admin\Coupons\CouponInterface::class,
            \App\Interface\Api\Admin\Coupons\CouponRepository::class
        );
        $this->app->bind(
            \App\Interface\Http\Admin\Orders\OrderInterface::class,
            \App\Interface\Http\Admin\Orders\OrderRepository::class
        );
        $this->app->bind(
            \App\Interface\Api\Admin\Orders\OrderInterface::class,
            \App\Interface\Api\Admin\Orders\OrderRepository::class
        );
        $this->app->bind(
            \App\Interface\Http\Admin\Users\UserInterface::class,
            \App\Interface\Http\Admin\Users\UserRepository::class
        );
        $this->app->bind(
            \App\Interface\Http\User\Carts\CartInterface::class,
            \App\Interface\Http\User\Carts\CartRepository::class
        );
        $this->app->bind(
            \App\Interface\Api\User\Carts\CartInterface::class,
            \App\Interface\Api\User\Carts\CartRepository::class
        );
        $this->app->bind(
            \App\Interface\Http\User\Orders\OrderInterface::class,
            \App\Interface\Http\User\Orders\OrderRepository::class
        );
        $this->app->bind(
            \App\Interface\Http\User\Checkouts\CheckoutInterface::class,
            \App\Interface\Http\User\Checkouts\CheckoutRepository::class
        );
        $this->app->bind(
            \App\Interface\Http\User\Details\DetailInterface::class,
            \App\Interface\Http\User\Details\DetailRepository::class
        );
        $this->app->bind(WishlistInterface::class, WishlistRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // The storefront header carries the cart and favorites counts on every
        // page, so the layout needs them without each component passing them.
        View::composer('layouts.user', function ($view) {
            $cart = app(CartInterface::class)->findCartBySession();

            $view->with([
                'cartItemCount' => $cart ? (int) $cart->items()->sum('quantity') : 0,
                'wishlistCount' => app(WishlistInterface::class)->count(),
            ]);
        });
    }
}
