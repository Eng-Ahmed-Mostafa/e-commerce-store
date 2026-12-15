<?php

namespace App\Livewire\Admin\Order;

use App\Enum\ModeTypeDetial;
use App\Interface\Http\Admin\Orders\OrderInterface;
use App\Models\Order;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    /**
     * Properties
     */

    private OrderInterface $orderRepository;
    public ModeTypeDetial $mode;
    public ?Order $order = null;

    /** Search term kept in the query string so it survives pagination. */
    #[Url]
    public string $search = '';


    public function boot(OrderInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function mount($id = null)
    {
        $route = request()->route();
        $this->mode = match ($route->getName()) {
            'admin.orders.details' => ModeTypeDetial::DETAILS,
            'admin.orders' => ModeTypeDetial::DISPLAY,
            default => ModeTypeDetial::DISPLAY,
        };

        if($this->mode === ModeTypeDetial::DETAILS) {
            $this->order = $this->orderRepository->getAllOrdersWithDetails($id);
        }
    }

    public function updatedSearch(): void
    {
        $this->search = trim($this->search);
        $this->resetPage();
    }

    public function render()
    {
        $orders = Order::query()
            ->with(['detail', 'order_items', 'user'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . $this->search . '%';

                $query->where(function ($query) use ($term) {
                    $query->where('id', 'like', $term)
                        ->orWhereHas('detail', fn ($detail) => $detail
                            ->where('full_name', 'like', $term)
                            ->orWhere('phone', 'like', $term))
                        ->orWhereHas('user', fn ($user) => $user
                            ->where('name', 'like', $term)
                            ->orWhere('phone', 'like', $term));
                });
            })
            ->paginate(10);

        return view('livewire.admin.order.index',compact('orders'))->layout('layouts.admin');
    }
}
