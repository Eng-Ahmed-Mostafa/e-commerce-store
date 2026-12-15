<main class="pt-90" style="padding-top: 0px;">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
        <h2 class="page-title">Order #{{ $order->id }}</h2>
        <div class="row">
            <x-users.dashborad></x-users.dashborad>

            <div class="col-lg-9">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="text-secondary">
                        Placed on
                        <span class="text-dark">
                            {{ $order->ordered_date ? $order->ordered_date->format('d M Y, h:i A') : '-' }}
                        </span>
                    </div>
                    <span
                        class="badge
                            {{ $order->status == 'pending'
                                ? 'bg-info'
                                : ($order->status == 'ordered'
                                    ? 'bg-success'
                                    : ($order->status == 'cancelled'
                                        ? 'bg-danger'
                                        : 'bg-primary')) }}">
                        {{ $order->status ?? '-' }}
                    </span>
                </div>

                <div class="wg-table table-all-user">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($order->order_items as $item)
                                    <tr>
                                        <td class="pname">
                                            <div class="name">
                                                @if ($item->product)
                                                    <a href="{{ route('details', $item->product->id) }}"
                                                        class="body-title-2">{{ $item->product->name }}</a>
                                                @else
                                                    <span class="body-title-2">Product no longer available</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">${{ number_format($item->price ?? 0, 2) }}</td>
                                        <td class="text-center">{{ $item->quantity ?? 0 }}</td>
                                        <td class="text-center">
                                            ${{ number_format(($item->price ?? 0) * ($item->quantity ?? 0), 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">This order has no items.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6 mb-4">
                        <h5 class="text-uppercase mb-3">Delivery details</h5>
                        @if ($order->detail)
                            <div>{{ $order->detail->full_name }}</div>
                            <div>{{ $order->detail->phone }}</div>
                            <div>
                                {{ collect([
                                    $order->detail->no_building,
                                    $order->detail->area,
                                    $order->detail->town,
                                    $order->detail->city,
                                    $order->detail->state,
                                    $order->detail->pincode,
                                ])->filter()->implode(', ') ?: '-' }}
                            </div>
                            @if ($order->detail->landmark)
                                <div class="text-secondary">Landmark: {{ $order->detail->landmark }}</div>
                            @endif
                        @else
                            <p class="text-secondary mb-0">No delivery details were saved with this order.</p>
                        @endif

                        <div class="mt-3">
                            <span class="text-secondary">Delivered on</span>
                            <span>
                                {{ $order->delivered_date ? $order->delivered_date->format('d M Y') : 'Not delivered yet' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <h5 class="text-uppercase mb-3">Order summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>${{ number_format($order->total ?? 0, 2) }}</span>
                        </div>
                        @if ((float) $order->discount > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Discount</span>
                                <span>-${{ number_format($order->discount, 2) }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax</span>
                            <span>${{ number_format($order->tax ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <strong>Total</strong>
                            <strong>${{ number_format($order->total_amount ?? 0, 2) }}</strong>
                        </div>
                    </div>
                </div>

                <a href="{{ route('orders') }}" class="btn btn-outline-dark">Back to orders</a>
            </div>
        </div>
    </section>
</main>
