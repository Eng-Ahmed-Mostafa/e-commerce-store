<?php

namespace App\Livewire\Users;

use App\Interface\Http\User\Carts\CartInterface;
use App\Models\Cart as ModelsCart;
use App\Models\CartItem;
use Livewire\Component;

class Cart extends Component
{
    /**
     * Properties
     */
    public ?ModelsCart $cart;

    public float $subtotal = 0;

    public float $discount = 0;

    public float $total = 0;

    public float $tax = 0;

    public array $quantities = [];

    public array $subtotals = [];

    public ?string $coupon = null;

    protected CartInterface $cartRepository;

    /**
     * Summary of boot
     */
    public function boot(CartInterface $cartRepository)
    {
        $this->cartRepository = $cartRepository;
    }

    /**
     * Summary of mount
     */
    public function mount()
    {
        $this->cart = $this->cartRepository->findCartBySession();

        if (! $this->cart) {
            $this->cart = $this->cartRepository->create();
        }

        foreach ($this->cart->items as $item) {
            $this->quantities[$item->id] = $item->quantity;
            $this->updateSubtotal($item->id, $item->product->sale_price ?? $item->product->price);
        }

        $this->discount = $this->cart->discount_value ?? 0;
        $this->calculateTotal();
    }

    /**
     * Load a cart item only when it belongs to the cart shown to this visitor,
     * so an item id from another cart cannot be changed or removed.
     */
    private function findOwnedItem($itemId): ?CartItem
    {
        if (! $this->cart) {
            return null;
        }

        $item = $this->cartRepository->getItemById($itemId);

        return $item && $item->cart_id === $this->cart->id ? $item : null;
    }

    /**
     * Summary of increment
     */
    public function increment($itemId)
    {
        $item = $this->findOwnedItem($itemId);

        if ($item && $this->quantities[$itemId] < $item->product->quantity) {
            $this->quantities[$itemId]++;
            $this->updateSubtotal($itemId, $item->product->sale_price ?? $item->product->price);

            $price = $item->product->sale_price ?? $item->product->price;
            $this->cartRepository->updateItem($item, $this->quantities[$itemId], $price);

            $this->calculateTotal();
        }
    }

    /**
     * Summary of decrement
     */
    public function decrement($itemId)
    {
        $item = $this->findOwnedItem($itemId);

        if ($item && $this->quantities[$itemId] > 1) {
            $this->quantities[$itemId]--;
            $this->updateSubtotal($itemId, $item->product->sale_price ?? $item->product->price);

            $price = $item->product->sale_price ?? $item->product->price;
            $this->cartRepository->updateItem($item, $this->quantities[$itemId], $price);

            $this->calculateTotal();
        }
    }

    /**
     * Summary of calculateTotal
     */
    public function calculateTotal()
    {
        $coupon = $this->cart->coupon;

        $data = $this->cartRepository->calculateTotalForCart(
            $this->cart,
            $coupon?->type ?? 'fixed',
            $coupon?->value ?? 0
        );

        $this->subtotal = $data['subtotal'];
        $this->discount = $data['discount'];
        $this->tax = $data['tax'];
        $this->total = $data['total'];
    }

    /**
     * Summary of checkCoupon
     */
    public function checkCoupon()
    {
        $coupon = $this->cartRepository->getCouponByCode($this->coupon);

        if (! $coupon) {
            session()->flash('faild', 'Coupon not found');
            return;
        }

        $subtotal = $this->cart->items->sum(function ($item) {
            $price = $item->product->sale_price ?? $item->product->price;

            return $price * $item->quantity;
        });

        if ($error = $this->cartRepository->couponError($coupon, $subtotal)) {
            session()->flash('faild', $error);
            return;
        }

        $data = $this->cartRepository->calculateTotalForCart($this->cart, $coupon->type, $coupon->value);

        $subtotal = $data['subtotal'];
        $discount = $data['discount'];

        $this->cart->coupon_id = $coupon->id;
        $this->subtotal = $subtotal;

        $this->cart->discount_value = $discount;
        $this->discount = $discount;

        $this->cart->save();

        $this->cart->refresh();
        $this->cart->load('items.product', 'coupon');

        session()->flash('success', 'Coupon applied successfully');
    }

    /**
     * Summary of updateSubtotal
     */
    public function updateSubtotal($itemId, $price)
    {
        $this->subtotals[$itemId] = $this->quantities[$itemId] * $price;
    }

    /**
     * Summary of checkout
     */
    public function checkout()
    {
        return $this->redirectRoute('user.checkout', navigate: true);
    }

    /**
     * Summary of render
     */
    public function render()
    {
        return view('livewire.users.cart', [
            'cart' => $this->cart,
            'discount' => $this->discount,
        ])->layout('layouts.user');
    }

    /**
     * Summary of removeItem
     */
    public function removeItem($itemId)
    {
        $item = $this->findOwnedItem($itemId);

        if ($item) {
            $this->cartRepository->removeItem($item);
            unset($this->quantities[$itemId]);
            unset($this->subtotals[$itemId]);
            $this->cart->refresh();
            $this->calculateTotal();
        }
    }
}
