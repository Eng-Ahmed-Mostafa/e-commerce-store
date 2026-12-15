<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Orders</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <div class="text-tiny">Dashboard</div>
                </a>
            </li>
            <li>
                <i class="icon-chevron-right"></i>
            </li>
            <li>
                <div class="text-tiny">Orders</div>
            </li>
        </ul>
    </div>

    <div class="wg-box">
        <div class="flex items-center justify-between gap10 flex-wrap">
            <div class="wg-filter flex-grow">
                <form class="form-search" onsubmit="return false">
                    <fieldset class="name">
                        <input type="text" placeholder="Search orders by number, customer or phone" class="" name="search" tabindex="2"
                            wire:model.live.debounce.400ms="search" autocomplete="off">
                    </fieldset>
                    <div class="button-submit">
                        <button class="" type="submit"><i class="icon-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
        <div class="wg-table table-all-user">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th style="width:70px">OrderNo</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Phone</th>
                            <th class="text-center">Subtotal</th>
                            <th class="text-center">Tax</th>
                            <th class="text-center">Total</th>

                            <th class="text-center">Status</th>
                            <th class="text-center">Order Date</th>
                            <th class="text-center">Total Items</th>
                            <th class="text-center">Delivered On</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="text-center">{{ $loop->iteration + $orders->firstItem() - 1 }}</td>
                                <td class="text-center">{{ $order->detail?->full_name ?? $order->user->name }}</td>
                                <td class="text-center">{{ $order->detail?->phone ?? $order->user->phone ?? '—' }}</td>
                                <td class="text-center">${{ $order->total }}</td>
                                <td class="text-center">${{ $order->tax }}</td>
                                <td class="text-center">${{ $order->total_amount }}</td>

                                <td class="text-center">{{ $order->status }}</td>
                                <td class="text-center">{{ $order->ordered_date }}</td>
                                <td class="text-center">{{ $order->order_items->sum('quantity') }}</td>
                                <td class="text-center">{{ $order->delivered_date }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.orders.details', $order->id) }}">
                                        <div class="list-icon-function view-icon">
                                            <div class="item eye">
                                                <i class="icon-eye"></i>
                                            </div>
                                        </div>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                                            @if ($orders->isEmpty())
                            <tr>
                                <td colspan="11" class="text-center">
                                    {{ $search !== '' ? 'No orders found matching "' . $search . '".' : 'No orders yet.' }}
                                </td>
                            </tr>
                        @endif

</tbody>
                </table>
            </div>
        </div>
        <div class="divider"></div>
        <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
            {{ $orders->links('livewire::bootstrap') }}
        </div>
    </div>
</div>
