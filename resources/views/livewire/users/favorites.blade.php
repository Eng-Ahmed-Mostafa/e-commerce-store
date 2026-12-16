<main class="pt-90">
    <div class="mb-md-1 pb-md-3"></div>
    <section class="shop-main container pt-4 pt-xl-5">
        <div class="d-flex justify-content-between align-items-end mb-4 pb-md-2">
            <div>
                <h1 class="page-title mb-1">Your Favorites</h1>
                <p class="text-secondary mb-0">
                    {{ $products->total() }} {{ \Illuminate\Support\Str::plural('item', $products->total()) }} saved
                </p>
            </div>
            <a href="{{ route('shop') }}" class="btn-link fw-medium text-uppercase">Continue shopping</a>
        </div>

        @if ($products->isEmpty())
            <div class="favorites-empty text-center py-5 my-5">
                <svg width="40" height="40" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"
                    class="mb-3">
                    <use href="#icon_heart" />
                </svg>
                <h2 class="h4 mb-2">No favorites yet</h2>
                <p class="text-secondary mb-4">Tap the heart on any product to save it here.</p>
                <a href="{{ route('shop') }}" class="btn btn-primary">Browse the shop</a>
            </div>
        @else
            <div class="products-grid row row-cols-2 row-cols-md-3" id="favorites-grid">
                @foreach ($products as $product)
                    <div class="product-card-wrapper">
                        <div class="product-card mb-3 mb-md-4 mb-xxl-5">
                            <div class="pc__img-wrapper">
                                <a href="{{ route('details', ['product' => $product->id]) }}">
                                    <img loading="lazy" src="{{ \App\Support\Media::url($product->image) }}" width="330"
                                        height="400" alt="{{ $product->name }}" class="pc__img">
                                </a>
                                <button type="button" wire:click="remove({{ $product->id }})"
                                    class="pc__btn-wl position-absolute top-0 end-0 bg-transparent border-0 active"
                                    title="Remove from favorites" aria-pressed="true">
                                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <use href="#icon_heart" />
                                    </svg>
                                </button>
                            </div>

                            <div class="pc__info position-relative">
                                <p class="pc__category">{{ $product->category?->name }}</p>
                                <h6 class="pc__title"><a
                                        href="{{ route('details', ['product' => $product->id]) }}">{{ $product->name }}</a>
                                </h6>
                                <div class="product-card__price d-flex">
                                    <span class="money price">${{ $product->sale_price }}</span>
                                </div>

                                <button type="button" wire:click="addToCart({{ $product->id }})"
                                    class="btn btn-primary btn-addtocart w-100 mt-3">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @endif
    </section>
</main>
