<?php

namespace App\Interface\Http\User\Orders;

use App\Models\OrderItem;

interface OrderInterface
{
    public function getOrders();
    public function getOrdersByUserIdWithDetails();
    public function createOrder(array $data);
    public function createItem(int $orderId, $item);
}
