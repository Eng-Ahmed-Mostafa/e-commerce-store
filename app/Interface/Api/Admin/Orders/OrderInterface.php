<?php

namespace App\Interface\Api\Admin\Orders;

interface OrderInterface
{
    public function getAllOrdersPaginated();

    public function getAllOrdersWithDetails(int $id);
}
