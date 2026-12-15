<?php

namespace App\Livewire\Users\Dashboard;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OrderShow extends Component
{
    public Order $order;

    /**
     * A customer may only open their own orders. Anyone else gets a 404 so the
     * page does not even confirm that the order exists.
     */
    public function mount(Order $order): void
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 404);

        $this->order = $order->load(['detail', 'order_items.product']);
    }

    public function render()
    {
        return view('livewire.users.dashboard.order-show', ['order' => $this->order])
            ->layout('layouts.user');
    }
}
