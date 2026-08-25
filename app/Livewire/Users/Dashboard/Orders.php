<?php

namespace App\Livewire\Users\Dashboard;

use App\Interface\Http\User\Orders\OrderInterface;
use Livewire\Component;

class Orders extends Component
{
    protected OrderInterface $orderRepository;

    public function boot(OrderInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function render()
    {
        $orders = $this->orderRepository->getOrders();
        return view('livewire.users.dashboard.orders',compact('orders'))->layout('layouts.user');
    }
}
