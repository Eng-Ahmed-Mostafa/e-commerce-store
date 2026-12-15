<h2 class="page-title">Contact us</h2>

<p>The quickest way to reach us is by email. We read every message and reply as soon as we can.</p>

<ul class="list-unstyled my-4">
    @if (config('store.contact_email'))
        <li class="mb-2">
            <strong>Email:</strong>
            <a href="mailto:{{ config('store.contact_email') }}">{{ config('store.contact_email') }}</a>
        </li>
    @endif
    @if (config('store.contact_phone'))
        <li class="mb-2"><strong>Phone:</strong> {{ config('store.contact_phone') }}</li>
    @endif
    @if (config('store.address'))
        <li class="mb-2"><strong>Address:</strong> {{ config('store.address') }}</li>
    @endif
    @if (config('store.support_hours'))
        <li class="mb-2"><strong>Support hours:</strong> {{ config('store.support_hours') }}</li>
    @endif
</ul>

<p>If you are writing about an order, please include the order number shown in your
    <a href="{{ route('orders') }}">order history</a> so we can look it up straight away.</p>
