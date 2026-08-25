<?php

namespace App\Livewire\Users\Dashboard;

use App\Interface\Http\User\Orders\OrderInterface;
use Livewire\Component;

class Addresses extends Component
{
    protected OrderInterface $orderRepository;
    public function boot(OrderInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }
    public function render()
    {
        $order = $this->orderRepository->getOrdersByUserIdWithDetails();
        return view('livewire.users.dashboard.addresses',compact('order'))->layout('layouts.user');
    }
}
