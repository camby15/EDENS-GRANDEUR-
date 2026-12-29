@php
    $photos = array_values(array_filter(array_map('trim', explode(',', (string) $product->photo))));
    $photo = $photos[0] ?? asset('backend/img/thumbnail-default.jpg');
    $discount = (float) ($product->discount ?? 0);
    $price = (float) $product->price;
    $salePrice = Helper::salePrice($price, $discount);
    $inStock = (int) ($product->stock ?? 0) > 0;
    $condition = $product->condition ?? '';
@endphp
<div class="single-product">
    <div class="product-img">
        <a href="{{ route('product-detail', $product->slug) }}">
            <img class="default-img" src="{{ $photo }}" alt="{{ $product->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('backend/img/thumbnail-default.jpg') }}';">
            <img class="hover-img" src="{{ $photo }}" alt="{{ $product->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('backend/img/thumbnail-default.jpg') }}';">
            @if(!$inStock)
                <span class="out-of-stock">Sold Out</span>
            @elseif($condition === 'new')
                <span class="new">New</span>
            @elseif($condition === 'hot')
                <span class="hot">Hot</span>
            @elseif($discount > 0)
                <span class="price-dec">{{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }}% Off</span>
            @endif
        </a>
        <div class="button-head">
            <div class="product-action">
                <a data-toggle="modal" data-target="#{{ $product->id }}" title="Quick View" href="#"><i class="ti-eye"></i><span>Quick Shop</span></a>
                <a title="Wishlist" href="{{ route('add-to-wishlist', $product->slug) }}"><i class="ti-heart"></i><span>Add to Wishlist</span></a>
            </div>
            <div class="product-action-2">
                @if($inStock)
                    <a title="Add to cart" href="{{ route('add-to-cart', $product->slug) }}">Add to cart</a>
                @else
                    <span title="Sold out">Sold out</span>
                @endif
            </div>
        </div>
    </div>
    <div class="product-content">
        <h3><a href="{{ route('product-detail', $product->slug) }}">{{ $product->title }}</a></h3>
        <div class="product-price">
            <span>{{ Helper::currency() }}{{ number_format($salePrice, 2) }}</span>
            @if($discount > 0)
                <del class="u-pad-left-4">{{ Helper::currency() }}{{ number_format($price, 2) }}</del>
            @endif
        </div>
    </div>
</div>
