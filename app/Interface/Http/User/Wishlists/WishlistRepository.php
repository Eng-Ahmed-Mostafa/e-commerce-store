<?php

namespace App\Interface\Http\User\Wishlists;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class WishlistRepository implements WishlistInterface
{
    private function sessionId(): string
    {
        return session()->getId();
    }

    public function ids(): array
    {
        return Wishlist::where('session_id', $this->sessionId())
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function has(int $productId): bool
    {
        return Wishlist::where('session_id', $this->sessionId())
            ->where('product_id', $productId)
            ->exists();
    }

    public function toggle(int $productId): bool
    {
        $row = Wishlist::where('session_id', $this->sessionId())
            ->where('product_id', $productId)
            ->first();

        if ($row) {
            $row->delete();

            return false;
        }

        Wishlist::create([
            'session_id' => $this->sessionId(),
            'product_id' => $productId,
        ]);

        return true;
    }

    public function remove(int $productId): void
    {
        Wishlist::where('session_id', $this->sessionId())
            ->where('product_id', $productId)
            ->delete();
    }

    public function count(): int
    {
        return Wishlist::where('session_id', $this->sessionId())->count();
    }

    public function products(int $perPage = 9): LengthAwarePaginator
    {
        $ids = $this->ids();

        if ($ids === []) {
            return Product::whereRaw('1 = 0')->paginate($perPage);
        }

        return Product::whereIn('id', $ids)->orderByDesc('id')->paginate($perPage);
    }
}
