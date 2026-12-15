<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="shop-checkout container">
        <h2 class="page-title">Cart</h2>
        <div class="checkout-steps">
            <a href="{{ route('cart') }}" class="checkout-steps__item active">
                <span class="checkout-steps__item-number">01</span>
                <span class="checkout-steps__item-title">
                    <span>Shopping Bag</span>
                    <em>Manage Your Items List</em>
                </span>
            </a>
            <a href="{{ route('user.checkout') }}" class="checkout-steps__item">
                <span class="checkout-steps__item-number">02</span>
                <span class="checkout-steps__item-title">
                    <span>Shipping and Checkout</span>
                    <em>Checkout Your Items List</em>
                </span>
            </a>
            <a href="{{ route('confirmation') }}" class="checkout-steps__item">
                <span class="checkout-steps__item-number">03</span>
                <span class="checkout-steps__item-title">
                    <span>Confirmation</span>
                    <em>Review And Submit Your Order</em>
                </span>
            </a>
        </div>
        <div class="shopping-cart">
            <div class="cart-table__wrapper">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th></th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($cart && $cart->items)
                            @foreach ($cart->items as $key => $item)
                                <tr>
                                    <td>
                                        <div class="shopping-cart__product-item">
                                            <img loading="lazy" src="{{ \App\Support\Media::url($item->product->image) }}"
                                                width="120" height="120" alt="{{ $item->product->name }}" />
                                        </div>
                                    </td>
                                    <td>
                                        <div class="shopping-cart__product-item__detail">
                                            <h4>{{ $item->product->name }}</h4>
                                            <ul class="shopping-cart__product-item__options">
                                                <li>Color: Yellow</li>
                                                <li>Size: L</li>
                                            </ul>
                                        </div>
                                    </td>
                                    <td>
                                        <span
                                            class="shopping-cart__product-price">${{ $item->product->sale_price }}</span>
                                    </td>
                                    <td>
                                        <div class="qty-control position-relative">
                                            <input type="number" name="quantity" value="" wire:model.live="quantities.{{ $item->id }}"
                                                min="1" max="{{ $item->product->quantity }}" size="{{ $item->product->quantity }}" class="qty-control__number text-center">
                                            <div class="qty-control__reduce" wire:click="decrement({{ $item->id }})">-</div>
                                            <div class="qty-control__increase" wire:click="increment({{ $item->id }})">+</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="shopping-cart__subtotal">
                                            ${{ $subtotals[$item->id] ?? 0 }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" wire:click="removeItem({{ $item->id }})" class="remove-cart">
                                            <svg width="10" height="10" viewBox="0 0 10 10" fill="#767676"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M0.259435 8.85506L9.11449 0L10 0.885506L1.14494 9.74056L0.259435 8.85506Z" />
                                                <path
                                                    d="M0.885506 0.0889838L9.74057 8.94404L8.85506 9.82955L0 0.97449L0.885506 0.0889838Z" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
                <div class="cart-table-footer">
                    <form class="position-relative bg-body" wire:submit.prevent="checkCoupon">
                        <input class="form-control" type="text" name="coupon_code" placeholder="Coupon Code" wire:model="coupon">
                        <input class="btn-link fw-medium position-absolute top-0 end-0 h-100 px-4" type="submit"
                            value="APPLY COUPON">
                        @if (session('success'))
                            <div class="text-success fw-bold">{{ session('success') }}</div>
                        @elseif (session('faild'))
                            <div class="text-danger fw-bold">{{ session('faild') }}</div>
                        @endif
                    </form>
                    <button class="btn btn-light">UPDATE CART</button>
                </div>
            </div>
            <div class="shopping-cart__totals-wrapper">
                <div class="sticky-content">
                    <div class="shopping-cart__totals">
                        <h3>Cart Totals</h3>
                        <table class="cart-totals">
                            <tbody>
                                <tr>
                                    <th>Subtotal</th>
                                    <td>${{ number_format((float) ($subtotal ?? 0), 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Shipping</th>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input form-check-input_fill" type="checkbox"
                                                value="" id="free_shipping">
                                            <label class="form-check-label" for="free_shipping">Free shipping</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input form-check-input_fill" type="checkbox"
                                                value="" id="flat_rate">
                                            <label class="form-check-label" for="flat_rate">Flat rate: $49</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input form-check-input_fill" type="checkbox"
                                                value="" id="local_pickup">
                                            <label class="form-check-label" for="local_pickup">Local pickup:
                                                $8</label>
                                        </div>
                                        <div>Shipping to AL.</div>
                                        <div>
                                            <a href="#" class="menu-link menu-link_us-s">CHANGE ADDRESS</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>VAT</th>
                                    <td>${{ number_format(max(0, (float) ($cart->total ?? 0) - ((float) ($subtotal ?? 0) - (float) ($discount ?? 0))), 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Discount</th>
                                    <td>- ${{ $discount ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <th>Total</th>
                                    <td><strong>${{ number_format((float) ($cart->total ?? 0), 2) }}</strong></td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mobile_fixed-btn_wrapper">
                        <div class="button-wrapper container">
                            <a class="btn btn-primary btn-checkout" wire:click="checkout">PROCEED TO CHECKOUT</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
