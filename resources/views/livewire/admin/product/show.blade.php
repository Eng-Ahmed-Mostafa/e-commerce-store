<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Product Details</h3>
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
                <a href="{{ route('admin.product') }}">
                    <div class="text-tiny">Products</div>
                </a>
            </li>
            <li>
                <i class="icon-chevron-right"></i>
            </li>
            <li>
                <div class="text-tiny">{{ $product->name }}</div>
            </li>
        </ul>
    </div>

    @if (session('success'))
        <div class="alert alert-success mb-20">{{ session('success') }}</div>
    @endif

    <!-- product-details -->
    <div class="tf-section-2">
        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap mb-20">
                <h5 class="body-title-2">{{ $product->name }}</h5>
                <div class="flex items-center gap10 flex-wrap">
                    <a class="tf-button style-1"
                        href="{{ route('admin.product.edit', ['product' => $product->id]) }}">Edit product</a>
                    <a class="tf-button" href="{{ route('admin.product') }}">Back</a>
                </div>
            </div>

            <div class="cols gap22">
                <fieldset class="name mb-20">
                    <div class="body-title mb-10">Product name</div>
                    <div class="body-text">{{ $product->name }}</div>
                </fieldset>
                <fieldset class="name mb-20">
                    <div class="body-title mb-10">Slug</div>
                    <div class="body-text">{{ $product->slug }}</div>
                </fieldset>
            </div>

            <div class="cols gap22">
                <fieldset class="category mb-20">
                    <div class="body-title mb-10">Category</div>
                    <div class="body-text">{{ $product->category?->name ?? '—' }}</div>
                </fieldset>
                <fieldset class="brand mb-20">
                    <div class="body-title mb-10">Brand</div>
                    <div class="body-text">{{ $product->brand?->name ?? '—' }}</div>
                </fieldset>
            </div>

            <div class="cols gap22">
                <fieldset class="name mb-20">
                    <div class="body-title mb-10">Regular price</div>
                    <div class="body-text">${{ number_format((float) $product->price, 2) }}</div>
                </fieldset>
                <fieldset class="name mb-20">
                    <div class="body-title mb-10">Sale price</div>
                    <div class="body-text">
                        @if ($product->sale_price !== null && $product->sale_price !== '')
                            ${{ number_format((float) $product->sale_price, 2) }}
                        @else
                            —
                        @endif
                    </div>
                </fieldset>
            </div>

            <div class="cols gap22">
                <fieldset class="name mb-20">
                    <div class="body-title mb-10">SKU</div>
                    <div class="body-text">{{ $product->SKU !== null && $product->SKU !== '' ? $product->SKU : '—' }}</div>
                </fieldset>
                <fieldset class="name mb-20">
                    <div class="body-title mb-10">Quantity</div>
                    <div class="body-text">{{ $product->quantity }}</div>
                </fieldset>
            </div>

            <div class="cols gap22">
                <fieldset class="name mb-20">
                    <div class="body-title mb-10">Stock</div>
                    <div class="body-text">
                        {{ $product->stock === 'instock' ? 'In stock' : 'Out of stock' }}
                    </div>
                </fieldset>
                <fieldset class="name mb-20">
                    <div class="body-title mb-10">Featured</div>
                    <div class="body-text">
                        {{ (string) $product->feature === '1' ? 'Yes' : 'No' }}
                    </div>
                </fieldset>
            </div>

            <fieldset class="shortdescription mb-20">
                <div class="body-title mb-10">Short description</div>
                <div class="body-text">{{ $product->short_description ?: '—' }}</div>
            </fieldset>

            <fieldset class="description mb-20">
                <div class="body-title mb-10">Description</div>
                <div class="body-text">{!! nl2br(e($product->description ?: '—')) !!}</div>
            </fieldset>
        </div>

        <div class="wg-box">
            <fieldset class="mb-20">
                <div class="body-title mb-10">Main image</div>
                @if ($product->image)
                    <div class="upload-image mb-16">
                        <div class="item">
                            <img src="{{ \App\Support\Media::url($product->image) }}" alt="{{ $product->name }}">
                        </div>
                    </div>
                @else
                    <div class="text-tiny mb-16">No image uploaded.</div>
                @endif
            </fieldset>

            <fieldset>
                <div class="body-title mb-10">Gallery</div>
                @if (!empty($product->images))
                    <div class="upload-image">
                        @foreach ($product->images as $img)
                            <div class="item">
                                <img src="{{ \App\Support\Media::url($img) }}" alt="{{ $product->name }}">
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-tiny">No gallery images.</div>
                @endif
            </fieldset>
        </div>
    </div>
    <!-- /product-details -->
</div>
<!-- /main-content-wrap -->
