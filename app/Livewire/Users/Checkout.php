<?php

namespace App\Livewire\Users;

use App\Exceptions\CouponNotUsableException;
use App\Exceptions\InsufficientStockException;
use App\Interface\Http\User\Carts\CartInterface;
use App\Interface\Http\User\Checkouts\CheckoutInterface;
use App\Interface\Http\User\Details\DetailInterface;
use App\Interface\Http\User\Orders\OrderInterface;
use App\Services\CouponService;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Date;
use Livewire\Component;

class Checkout extends Component
{
    public $shippingdeltails;

    public $full_name;

    public $phone;

    public $pincode;

    public $state;

    public $town;

    public $no_building;

    public $area;

    public $landmark;

    public $cart;

    public $subtotal;

    public $tax;

    public $total;

    protected CheckoutInterface $checkoutRepository;

    protected CartInterface $cartRepository;

    protected OrderInterface $orderRepository;

    protected DetailInterface $detailRepository;

    protected InventoryService $inventory;

    protected CouponService $coupons;

    public function boot(
        CheckoutInterface $checkoutRepository,
        CartInterface $cartRepository,
        OrderInterface $orderRepository,
        DetailInterface $detailRepository,
        InventoryService $inventory,
        CouponService $coupons
    ) {
        $this->checkoutRepository = $checkoutRepository;
        $this->cartRepository = $cartRepository;
        $this->orderRepository = $orderRepository;
        $this->detailRepository = $detailRepository;
        $this->inventory = $inventory;
        $this->coupons = $coupons;
    }

    public function mount()
    {
        $this->cart = $this->cartRepository->findCartBySession();
        if (! $this->cart) {
            session()->flash('error', 'Your cart is empty.');

            return $this->redirectRoute('cart');
        }

        $this->cart->load('items.product', 'coupon');

        if ($this->cart->items()->count() === 0) {
            session()->flash('error', 'Your cart is empty.');

            return $this->redirectRoute('cart');
        }

        // Totals shown on the page must come from the same calculation the order
        // uses, not from a stale session value or a hardcoded VAT figure.
        $coupon = $this->cart->coupon;
        $data = $this->cartRepository->calculateTotalForCart(
            $this->cart,
            $coupon?->type ?? 'fixed',
            $coupon?->value ?? 0
        );

        $this->subtotal = $data['subtotal'];
        $this->tax = $data['tax'];
        $this->total = $data['total'];
    }

    public function rules()
    {
        return [
            'full_name' => 'required',
            'phone' => 'required',
            'pincode' => 'required',
            'state' => 'required',
            'town' => 'required',
        ];
    }

    public function save()
    {
        // An empty cart used to place a zero-value order; send the customer back
        // to the cart instead.
        if ($this->cart->items()->count() === 0) {
            session()->flash('error', 'Your cart is empty.');

            return $this->redirectRoute('cart');
        }

        $this->validate();

        $orderData = $this->orderData();

        try {
            $order = DB::transaction(function () use ($orderData) {
                $order = $this->orderRepository->createOrder($orderData);

                // Take the stock and record the coupon use inside the same
                // transaction as the order: a refusal leaves no order, no
                // stock movement and no coupon use behind.
                $this->inventory->reserve(InventoryService::quantitiesFor($this->cart->items));
                $this->coupons->redeem(
                    $this->cart->coupon_id,
                    Auth::id(),
                    (float) $orderData['total'],
                    $order->id
                );

                $detailData = $this->detailData();
                $detailData['order_id'] = $order->id;

                $this->detailRepository->createDetail($detailData);

                foreach ($this->cart->items as $item) {
                    $this->orderRepository->createItem($order->id, $item);
                }

                // The cart has become an order: empty it and drop the coupon so the
                // same items cannot be ordered a second time.
                $this->cart->items()->delete();
                $this->cart->update(['total' => 0, 'discount_value' => 0, 'coupon_id' => null]);

                return $order;
            });
        } catch (InsufficientStockException | CouponNotUsableException $e) {
            // The cart is untouched, so the customer can adjust it and retry.
            session()->flash('error', $e->getMessage());

            return;
        }

        session()->flash('messafe', 'ordered success');
        $this->redirectRoute('confirmation', navigate: true);

    }

    public function orderData()
    {
        $coupon = $this->cart->coupon;

        $data = $this->cartRepository->calculateTotalForCart(
            $this->cart,
            $coupon?->type ?? 'fixed',
            $coupon?->value ?? 0
        );

        return [
            'discount' => $data['discount'],
            'tax' => $data['tax'],
            // total is the items subtotal, total_amount what the customer owes.
            'total' => $data['subtotal'],
            'status' => 'ordered',
            'total_amount' => $data['total'],
            'ordered_date' => Date::now(),
            'user_id' => Auth::id(),
        ];
    }

    public function detailData()
    {
        return [
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'pincode' => $this->pincode,
            'state' => $this->state,
            'town' => $this->town,
            'no_building' => $this->no_building,
            'area' => $this->area,
            'landmark' => $this->landmark,
        ];
    }

    public function render()
    {
        return view('livewire.users.checkout')->layout('layouts.user');
    }
}
