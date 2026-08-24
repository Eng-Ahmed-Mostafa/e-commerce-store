<?php

namespace App\Interface\Http\Admin\Orders;


interface OrderInterface
{
    public function getAllOrdersPaginated();
    public function getAllOrdersWithDetails(int $id);
}
