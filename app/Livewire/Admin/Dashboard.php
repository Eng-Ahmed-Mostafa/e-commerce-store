<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;

    public function render()
    {
        $orders = Order::with(['user','order_items','detail'])->latest()->paginate(10);

        // The cards and the chart used to show numbers copied from the theme
        // demo; they are computed from the orders table now.
        $stats = [
            'total_orders' => Order::count(),
            'total_amount' => (float) Order::sum('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'pending_amount' => (float) Order::where('status', 'pending')->sum('total_amount'),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'delivered_amount' => (float) Order::where('status', 'delivered')->sum('total_amount'),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
            'cancelled_amount' => (float) Order::where('status', 'cancelled')->sum('total_amount'),
            // Revenue is what delivered orders are worth; order value is every
            // order placed, delivered or not.
            'revenue' => (float) Order::where('status', 'delivered')->sum('total_amount'),
            'order_value' => (float) Order::sum('total_amount'),
        ];

        $chart = [
            'total' => array_fill(0, 12, 0.0),
            'pending' => array_fill(0, 12, 0.0),
            'delivered' => array_fill(0, 12, 0.0),
            'cancelled' => array_fill(0, 12, 0.0),
        ];

        Order::whereNotNull('ordered_date')
            ->whereYear('ordered_date', now()->year)
            ->get(['ordered_date', 'status', 'total_amount'])
            ->each(function (Order $order) use (&$chart) {
                $month = (int) $order->ordered_date->format('n') - 1;
                $amount = (float) $order->total_amount;

                $chart['total'][$month] += $amount;

                if (array_key_exists($order->status, $chart)) {
                    $chart[$order->status][$month] += $amount;
                }
            });

        return view('livewire.admin.dashboard', compact('orders', 'stats', 'chart'))->layout('layouts.admin');
    }
}
