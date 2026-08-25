<?php

namespace App\Interface\Http\User\Orders;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderRepository implements OrderInterface
{
    public function getOrders()
    {
        return Order::where('user_id',Auth::id())->with('detail','order_items')->get();
    }

    public function getOrdersByUserIdWithDetails()
    {
        return Order::where('user_id',Auth::id())->with('detail', 'order_items')->latest()->first();
    }

    public function createOrder(array $data)
    {
        return Order::create($data);
    }

    public function createItem(int $orderId, $item)
    {
        return OrderItem::create([
            'order_id' => $orderId,
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'price' => $item->price,
        ]);
    }
}
