<?php

namespace App\Interface\Http\User\Wishlists;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface WishlistInterface
{
    /** Product ids the current visitor has saved. */
    public function ids(): array;

    public function has(int $productId): bool;

    /** Flip one product and report whether it is saved now. */
    public function toggle(int $productId): bool;

    public function remove(int $productId): void;

    public function count(): int;

    public function products(int $perPage = 9): LengthAwarePaginator;
}
