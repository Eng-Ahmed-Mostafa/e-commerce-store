<div class="col-lg-3">
    <ul class="account-nav">
        <li>
            <a href="{{ route('dashboard') }}"
                @class(['menu-link', 'menu-link_us-s', 'menu-link_active' => request()->routeIs('dashboard')])>Dashboard</a>
        </li>
        <li>
            <a href="{{ route('orders') }}"
                @class(['menu-link', 'menu-link_us-s', 'menu-link_active' => request()->routeIs('orders', 'orders.detail')])>Orders</a>
        </li>
        <li>
            <a href="{{ route('addresses') }}"
                @class(['menu-link', 'menu-link_us-s', 'menu-link_active' => request()->routeIs('addresses')])>Addresses</a>
        </li>
        <li>
            <a href="{{ route('dashboard') }}" class="menu-link menu-link_us-s">Account Details</a>
        </li>
        <li>
            <a href="#" class="menu-link menu-link_us-s">Wishlist</a>
        </li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-link menu-link_us-s">Logout</button>
            </form>
        </li>
    </ul>
</div>
