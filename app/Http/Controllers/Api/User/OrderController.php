<?php

namespace App\Http\Controllers\Api\User;

use App\Exceptions\CouponNotUsableException;
use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Interface\Api\User\Carts\CartInterface;
use App\Models\Cart;
use App\Models\Detail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CouponService;
use App\Services\InventoryService;
use App\Services\PaymobService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private CartInterface $cartRepository,
        private InventoryService $inventory,
        private CouponService $coupons
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with(['order_items', 'detail'])->where('user_id', Auth::id())->get();

        if ($orders->isEmpty()) {
            return $this->errorResponse('orders not found', 404);
        }

        return $this->successResponse(OrderResource::collection($orders), 'Orders retrieved successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'full_name' => 'required',
                'phone' => 'required',
                'pincode' => 'required',
                'state' => 'required',
                'town' => 'required',
                'city' => 'nullable',
                'no_building' => 'nullable',
                'area' => 'nullable',
                'landmark' => 'nullable',
            ]);
        } catch (ValidationException $e) {
            return $this->errorResponse('Validation failed', 422, $e->errors());
        }

        $cart = Cart::where('user_id', Auth::id())->with('items.product', 'coupon')->first();

        if (! $cart || $cart->items->isEmpty()) {
            return $this->errorResponse('Cart is empty', 400);
        }

        // Totals come from the cart so the order stores the same subtotal,
        // discount, 19% tax and payable total the customer saw.
        $coupon = $cart->coupon;

        $totals = $this->cartRepository->calculateTotalForCart(
            $cart,
            $coupon?->type ?? 'fixed',
            $coupon?->value ?? 0
        );

        try {
            $order = $this->placeOrder($request, $cart, $totals);
        } catch (InsufficientStockException | CouponNotUsableException $e) {
            // The cart is untouched, so the customer can adjust it and retry.
            return $this->errorResponse($e->getMessage(), 400);
        }

        return $this->successResponse(new OrderResource($order->load('order_items.product', 'detail')), 'Order created successfully');
    }

    /**
     * Write the order, its items and its delivery details, take the stock and
     * record the coupon use, all in one transaction.
     */
    private function placeOrder(Request $request, Cart $cart, array $totals): Order
    {
        return DB::transaction(function () use ($request, $cart, $totals) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'discount' => $totals['discount'],
                'tax' => $totals['tax'],
                'total' => $totals['subtotal'],
                'status' => 'ordered',
                'total_amount' => $totals['total'],
                'ordered_date' => Date::now(),
            ]);

            // Take the stock and record the coupon use inside the order
            // transaction: a refusal leaves no order behind and keeps the cart.
            $this->inventory->reserve(InventoryService::quantitiesFor($cart->items));
            $this->coupons->redeem(
                $cart->coupon_id,
                Auth::id(),
                (float) $totals['subtotal'],
                $order->id
            );

            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                ]);
            }

            Detail::create([
                'order_id' => $order->id,
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'pincode' => $request->pincode,
                'state' => $request->state,
                'town' => $request->town,
                'city' => $request->city,
                'no_building' => $request->no_building,
                'area' => $request->area,
                'landmark' => $request->landmark,
            ]);

            // The cart is now an order: empty it and drop the coupon so the
            // same items cannot be ordered twice.
            $cart->items()->delete();
            $cart->update(['total' => 0, 'discount_value' => 0, 'coupon_id' => null]);

            return $order;
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::where('user_id', Auth::id())->where('id', $id)->with(['order_items', 'detail'])->first();
        if (! $order) {
            return $this->errorResponse('Order not found', 404);
        }

        return $this->successResponse(new OrderResource($order));
    }

    public function lastOrder()
    {
        $order = Order::where('user_id', Auth::id())->with(['order_items', 'detail'])->latest()->first();
        if (! $order) {
            return $this->errorResponse('Order not found', 404);
        }

        return $this->successResponse(new OrderResource($order));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'full_name' => 'required',
                'phone' => 'required',
                'pincode' => 'required',
                'state' => 'required',
                'town' => 'required',
                'city' => 'nullable',
                'no_building' => 'nullable',
                'area' => 'nullable',
                'landmark' => 'nullable',
            ]);
        } catch (ValidationException $e) {
            return $this->errorResponse('Validation failed', 422, $e->errors());
        }

        $order = Order::where('user_id', Auth::id())->where('id', $id)->first();

        if (! $order) {
            return $this->errorResponse('Order not found', 404);
        }

        $detail = $order->detail;

        if (! $detail) {
            return $this->errorResponse('Order not found', 404);
        }

        $detail->update([
            'order_id' => $order->id,
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'pincode' => $request->pincode,
            'state' => $request->state,
            'town' => $request->town,
            'city' => $request->city,
            'no_building' => $request->no_building,
            'area' => $request->area,
            'landmark' => $request->landmark,
        ]);

        return $this->successResponse(new OrderResource($order->load('order_items', 'detail')), 'Order updated success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::where('user_id', Auth::id())->find($id);
        if (! $order) {
            return $this->errorResponse('Order not found', 404);
        }

        if ($order->detail) {
            $order->detail->delete();
        }

        $order->delete();

        return $this->successResponse(null, 'Order deleted successfully');

    }

    public function pay($orderId, PaymobService $paymob)
    {
        $user = Auth::user();
        $order = Order::where('id', $orderId)->where('user_id', $user->id)->first();

        if (! $order) {
            return $this->errorResponse('Order Not Found', 403);
        }

        // The customer pays the whole order (items + tax - discount), not only
        // the item subtotal, so charge total_amount and not total.
        $amountCents = (int) round($order->total_amount * 100);

        $authToken = $paymob->authenticate();

        if (! $authToken) {
            Log::error('Paymob authentication failed', ['order_id' => $order->id]);

            return $this->errorResponse('Payment could not be initialized', 500);
        }

        try {
            $paymobOrderId = $paymob->registerOrder($authToken, $amountCents, $order->id);
        } catch (\Exception $e) {
            Log::error('Paymob order registration failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return $this->errorResponse('Payment could not be initialized', 500);
        }

        $billing = [
            'apartment' => 'NA',
            'email' => $user->email ?? 'no-email@example.com',
            'floor' => 'NA',
            'first_name' => $user->name ?? 'User',
            'street' => 'NA',
            'building' => 'NA',
            'phone_number' => $user->phone ?? '01000000000',
            'shipping_method' => 'NA',
            'postal_code' => 'NA',
            'city' => 'Cairo',
            'country' => 'EG',
            'last_name' => 'User',
            'state' => 'NA',
        ];

        $paymentToken = $paymob->getPaymentKey($authToken, $amountCents, $paymobOrderId, $billing);

        if (! $paymentToken) {
            Log::error('Paymob payment key generation failed', ['order_id' => $order->id]);

            return $this->errorResponse('Payment could not be initialized', 500);
        }

        $iframeId = config('services.paymob.iframe_id');
        $paymentUrl = "https://accept.paymob.com/api/acceptance/iframes/$iframeId?payment_token=$paymentToken";

        return $this->successResponse(['url' => $paymentUrl], 'Payment link created successfully');
    }

    /**
     * Paymob transaction callback.
     *
     * Paymob posts the transaction here without any authentication, so the HMAC
     * signature in the payload is the only proof that the callback really came
     * from Paymob and that the amount was not tampered with.
     */
    public function paymentCallback(Request $request, PaymobService $paymob)
    {
        $payload = $request->input('obj');

        if (! is_array($payload) || empty($payload)) {
            Log::warning('Paymob callback rejected: missing payload', ['ip' => $request->ip()]);

            return response()->json(['message' => 'Invalid payload'], 400);
        }

        if (! $paymob->verifyCallbackSignature($payload, $request->input('hmac'))) {
            Log::warning('Paymob callback rejected: invalid HMAC signature', [
                'merchant_order_id' => data_get($payload, 'order.merchant_order_id'),
                'transaction_id' => data_get($payload, 'id'),
                'ip' => $request->ip(),
            ]);

            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $order = Order::find(data_get($payload, 'order.merchant_order_id'));

        if (! $order) {
            Log::warning('Paymob callback for an unknown order', [
                'merchant_order_id' => data_get($payload, 'order.merchant_order_id'),
            ]);

            return response()->json(['message' => 'Order not found'], 404);
        }

        if (! filter_var(data_get($payload, 'success'), FILTER_VALIDATE_BOOLEAN)) {
            Log::info('Paymob payment was not successful', [
                'order_id' => $order->id,
                'transaction_id' => data_get($payload, 'id'),
            ]);

            return response()->json(['message' => 'Payment not successful']);
        }

        $expectedCents = (int) round($order->total_amount * 100);

        if ((int) data_get($payload, 'amount_cents') !== $expectedCents) {
            Log::warning('Paymob callback amount does not match the order total', [
                'order_id' => $order->id,
                'expected_cents' => $expectedCents,
                'received_cents' => (int) data_get($payload, 'amount_cents'),
            ]);

            return response()->json(['message' => 'Amount mismatch'], 422);
        }

        if (! $order->paid_at) {
            $order->forceFill(['paid_at' => now(), 'status' => 'ordered'])->save();
        }

        return response()->json(['message' => 'Your pay done!']);
    }
}
