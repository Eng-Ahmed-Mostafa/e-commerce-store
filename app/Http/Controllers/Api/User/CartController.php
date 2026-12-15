<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use App\Interface\Api\Admin\Products\ProductInterface;
use App\Interface\Api\User\Carts\CartInterface;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;


class CartController extends Controller
{
    use ApiResponseTrait;

    protected CartInterface $cartRepository;
    protected ProductInterface $productRepository;

    public function __construct(
        CartInterface $cartRepository,
        ProductInterface $productRepository
    ) {
        $this->cartRepository = $cartRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Get current user's/session cart.
     */
    public function index()
    {
        $cart = $this->cartRepository->findOrCreate();

        $cart->load('items.product', 'coupon');

        return $this->successResponse(
            new CartResource($cart),
            'Cart retrieved successfully'
        );
    }

    /**
     * Add product to cart.
     */
    public function addItem(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $cart = $this->cartRepository->findOrCreate();

        $product = $this->productRepository->findProduct(
            $request->product_id
        );

        if (!$product) {
            return $this->errorResponse(
                'Product not found',
                404
            );
        }

        if ($product->quantity < 1) {
            return $this->errorResponse(
                'Product is out of stock',
                400
            );
        }

        $cartItem = $this->cartRepository->getItemByCartAndProduct(
            $cart->id,
            $product->id
        );

        $price = $product->sale_price ?? $product->price;

        if ($cartItem) {

            if ($cartItem->quantity + $request->input('quantity', 1) > $product->quantity) {
                return $this->errorResponse(
                    'Cannot add more items than available in stock',
                    400
                );
            }

            $this->cartRepository->updateItem(
                $cartItem,
                $cartItem->quantity + $request->input('quantity', 1),
                $price
            );

        } else {

            $this->cartRepository->createItem(
                $cart->id,
                $product->id,
                $request->input('quantity', 1),
                $price
            );
        }

        $this->cartRepository->calculateTotalForCart($cart);

        $cart->refresh();
        $cart->load('items.product', 'coupon');

        return $this->successResponse(
            new CartResource($cart),
            'Product added to cart successfully'
        );
    }

    /**
     * Increment item quantity.
     */
    public function incrementItemQuantity(int $itemId)
    {
        $cart = $this->cartRepository->findOrCreate();

        $item = $this->cartRepository->getItemById($itemId);

        if (!$item || $item->cart_id !== $cart->id) {
            return $this->errorResponse(
                'Item not found',
                404
            );
        }

        $item->load('product');

        if ($item->quantity >= $item->product->quantity) {
            return $this->errorResponse(
                'Cannot increment quantity. Stock limit reached.',
                400
            );
        }

        $price = $item->product->sale_price
            ?? $item->product->price;

        $this->cartRepository->updateItem(
            $item,
            $item->quantity + 1,
            $price
        );

        $this->cartRepository->calculateTotalForCart($cart);

        $cart->refresh();
        $cart->load('items.product', 'coupon');

        return $this->successResponse(
            new CartResource($cart),
            'Item quantity incremented successfully'
        );
    }

    /**
     * Decrement item quantity.
     */
    public function decrementItemQuantity(int $itemId)
    {
        $cart = $this->cartRepository->findOrCreate();

        $item = $this->cartRepository->getItemById($itemId);

        if (!$item || $item->cart_id !== $cart->id) {
            return $this->errorResponse(
                'Item not found',
                404
            );
        }

        if ($item->quantity <= 1) {
            return $this->errorResponse(
                'Cannot decrement quantity. Minimum quantity reached.',
                400
            );
        }

        $item->load('product');

        $price = $item->product->sale_price
            ?? $item->product->price;

        $this->cartRepository->updateItem(
            $item,
            $item->quantity - 1,
            $price
        );

        $this->cartRepository->calculateTotalForCart($cart);

        $cart->refresh();
        $cart->load('items.product', 'coupon');

        return $this->successResponse(
            new CartResource($cart),
            'Item quantity decremented successfully'
        );
    }

    /**
     * Apply coupon.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $cart = $this->cartRepository->findOrCreate();

        $coupon = $this->cartRepository->getCouponByCode(
            $request->code
        );

        if (!$coupon) {
            return $this->errorResponse(
                'Invalid coupon code',
                404
            );
        }

        $subtotal = $cart->items->sum(function ($item) {
            $price = $item->product->sale_price ?? $item->product->price;

            return $price * $item->quantity;
        });

        if ($error = $this->cartRepository->couponError($coupon, $subtotal)) {
            return $this->errorResponse($error, 400);
        }

        $this->cartRepository->applyCoupon(
            $cart,
            $coupon
        );

        $this->cartRepository->calculateTotalForCart(
            $cart,
            $coupon->type,
            $coupon->value
        );

        $cart->refresh();
        $cart->load('items.product', 'coupon');

        return $this->successResponse(
            new CartResource($cart),
            'Coupon applied successfully'
        );
    }

    /**
     * Remove item from cart.
     */
    public function removeItem(int $itemId)
    {
        $cart = $this->cartRepository->findOrCreate();

        $item = $this->cartRepository->getItemById($itemId);

        if (!$item || $item->cart_id !== $cart->id) {
            return $this->errorResponse(
                'Item not found',
                404
            );
        }

        $this->cartRepository->removeItem($item);

        $this->cartRepository->calculateTotalForCart($cart);

        $cart->refresh();
        $cart->load('items.product', 'coupon');

        return $this->successResponse(
            new CartResource($cart),
            'Item removed from cart successfully'
        );
    }
}
