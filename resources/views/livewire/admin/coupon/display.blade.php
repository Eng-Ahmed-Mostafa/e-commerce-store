<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Coupons</h3>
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
                <div class="text-tiny">Coupons</div>
            </li>
        </ul>
    </div>

    <div class="wg-box">
        <div class="flex items-center justify-between gap10 flex-wrap">
            <div class="wg-filter flex-grow">
                <form class="form-search" onsubmit="return false">
                    <fieldset class="name">
                        <input type="text" placeholder="Search coupons by code" class="" name="search" tabindex="2"
                            wire:model.live.debounce.400ms="search" autocomplete="off">
                    </fieldset>
                    <div class="button-submit">
                        <button class="" type="submit"><i class="icon-search"></i></button>
                    </div>
                </form>
            </div>
            <a class="tf-button style-1 w208" href="{{ route('admin.coupon.create') }}"><i class="icon-plus"></i>Add
                new</a>
        </div>
        <div class="wg-table table-all-user">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Cart Value</th>
                            <th>Used</th>
                            <th>Max uses</th>
                            <th>Expiry Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($coupons as $coupon)
                            <tr>
                                <td>{{ $loop->iteration + $coupons->firstItem() - 1 }}</td>
                                <td>{{ $coupon->code }}</td>
                                <td>{{ $coupon->type }}</td>
                                <td>{{ $coupon->value }}</td>
                                <td>{{ $coupon->cart_value }}</td>
                                <td>{{ $coupon->used_count }}</td>
                                <td>{{ $coupon->max_uses ?? 'Unlimited' }}</td>
                                <td>{{ $coupon->expiry_date?->format('d M Y') ?? '—' }}</td>
                                <td>
                                    <div class="list-icon-function">
                                        <a href="{{ route('admin.coupon.edit', ['coupon' => $coupon->id]) }}"
                                            wire:navigate>
                                            <div class="item edit">
                                                <i class="icon-edit-3"></i>
                                            </div>
                                        </a>
                                        <div class="item text-danger delete"
                                            wire:click="deleteCoupon({{ $coupon->id }})">
                                            <i class="icon-trash-2"></i>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                                            @if ($coupons->isEmpty())
                            <tr>
                                <td colspan="9" class="text-center">
                                    {{ $search !== '' ? 'No coupons found matching "' . $search . '".' : 'No coupons yet.' }}
                                </td>
                            </tr>
                        @endif

</tbody>
                </table>
            </div>
        </div>
        <div class="divider"></div>
        <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
            {{ $coupons->links('livewire::bootstrap') }}

        </div>
    </div>
</div>
