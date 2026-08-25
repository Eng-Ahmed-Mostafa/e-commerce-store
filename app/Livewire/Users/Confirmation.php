<?php

namespace App\Livewire\Users;

use App\Interface\Http\User\Orders\OrderInterface;
use Livewire\Component;

class Confirmation extends Component
{
    protected OrderInterface $orderRepository;
    public function boot(OrderInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }
    public function render()
    {
        $order =  $this->orderRepository->getOrdersByUserIdWithDetails();
        return view('livewire.users.confirmation',compact('order'))->layout('layouts.user');
    }
}
