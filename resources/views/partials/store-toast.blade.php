{{-- Fixed feedback for storefront actions: visible wherever the shopper is
     scrolled, and keeps the header cart and favorites counts in step. --}}
<div id="store-toast" class="store-toast" aria-live="polite" aria-atomic="true"></div>

<script>
    (function () {
        var host = document.getElementById('store-toast');

        function showToast(message, type) {
            if (!message || !host) {
                return;
            }

            var item = document.createElement('div');
            item.className = 'store-toast__item store-toast__item--' + (type || 'success');
            item.setAttribute('role', type === 'error' ? 'alert' : 'status');
            item.textContent = message;
            host.appendChild(item);

            setTimeout(function () {
                item.remove();
            }, 3500);
        }

        function setCount(selector, count) {
            var value = Number(count) || 0;

            document.querySelectorAll(selector).forEach(function (el) {
                el.textContent = value;

                if (value) {
                    el.style.removeProperty('display');
                } else {
                    // the badge carries a display utility, so hiding it needs
                    // to win over that class
                    el.style.setProperty('display', 'none', 'important');
                }
            });
        }

        // Livewire hands a listener either the params themselves or an event
        // carrying them on detail (an object for named params, an array for
        // positional ones), depending on the version. Accept all three.
        function params(payload) {
            if (!payload) {
                return {};
            }

            var detail = payload.detail;

            if (Array.isArray(detail)) {
                return detail[0] || {};
            }

            if (detail && typeof detail === 'object') {
                return detail;
            }

            if (Array.isArray(payload)) {
                return payload[0] || {};
            }

            return typeof payload === 'object' ? payload : {};
        }

        function ready() {
            Livewire.on('store-toast', function (event) {
                var p = params(event);
                showToast(p.message, p.type);
            });

            Livewire.on('cart-updated', function (event) {
                setCount('.js-cart-items-count', params(event).count);
            });

            Livewire.on('wishlist-updated', function (event) {
                setCount('.js-wishlist-count', params(event).count);
            });
        }

        if (window.Livewire && typeof window.Livewire.on === 'function') {
            ready();
        } else {
            document.addEventListener('livewire:init', ready);
        }
    })();
</script>
