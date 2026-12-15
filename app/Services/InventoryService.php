<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;

class InventoryService
{
    /**
     * Turn a collection of cart items into "product id => quantity" pairs so
     * two lines of the same product are counted together.
     *
     * @return array<int, int>
     */
    public static function quantitiesFor(iterable $items): array
    {
        $quantities = [];

        foreach ($items as $item) {
            $productId = (int) $item->product_id;
            $quantities[$productId] = ($quantities[$productId] ?? 0) + (int) $item->quantity;
        }

        return $quantities;
    }

    /**
     * Take the ordered quantities out of stock.
     *
     * Must run inside the order's database transaction: a refusal throws, which
     * rolls back the order, the stock movement and the coupon use together.
     *
     * @param  array<int, int>  $quantities  product id => quantity ordered
     *
     * @throws InsufficientStockException
     */
    public function reserve(array $quantities): void
    {
        // Lock in a stable order so two orders touching the same products
        // cannot deadlock each other.
        ksort($quantities);

        foreach ($quantities as $productId => $quantity) {
            $quantity = (int) $quantity;

            if ($quantity < 1) {
                continue;
            }

            // SELECT ... FOR UPDATE: a second order for the last unit waits
            // here and then reads the quantity the first one left behind, so
            // the same unit cannot be sold twice.
            $product = Product::whereKey($productId)->lockForUpdate()->first();

            if (! $product) {
                throw new InsufficientStockException('A product in your cart is no longer available.');
            }

            $available = (int) $product->quantity;

            if ($available < $quantity) {
                throw new InsufficientStockException($available > 0
                    ? "Only {$available} left in stock for \"{$product->name}\"."
                    : "\"{$product->name}\" is out of stock.");
            }

            $product->quantity = $available - $quantity;

            // products.stock is a separate flag the admin sets by hand, but it
            // must not keep saying "instock" once the last unit has been sold.
            if ($product->quantity === 0) {
                $product->stock = 'outstock';
            }

            $product->save();
        }
    }
}
