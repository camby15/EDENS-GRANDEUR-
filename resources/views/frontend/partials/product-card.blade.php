@php
    $photos = array_values(array_filter(array_map('trim', explode(',', (string) $product->photo))));
    $photo = $photos[0] ?? '';
    $hoverPhoto = $photos[1] ?? $photo;
    $discount = (float) ($product->discount ?? 0);
    $price = (float) $product->price;
    $salePrice = Helper::salePrice($price, $discount);
    $inStock = (int) ($product->stock ?? 0) > 0;
    $condition = $product->condition ?? '';
@endphp
<div class="single-product shop-card">
    <div class="product-img">
        <a href="{{ route('product-detail', $product->slug) }}" class="shop-card__media">
            <img class="default-img" src="{{ $photo }}" alt="{{ $product->title }}">
            <img class="hover-img" src="{{ $hoverPhoto }}" alt="">
            @if(!$inStock)
                <span class="out-of-stock">Sold Out</span>
            @elseif($discount > 0)
                <span class="price-dec">{{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }}% Off</span>
            @elseif($condition === 'new')
                <span class="new">New</span>
            @elseif($condition === 'hot')
                <span class="hot">Hot</span>
            @endif
        </a>
        <div class="button-head">
            <div class="product-action">
                <a data-toggle="modal" data-target="#{{ $product->id }}" title="Quick View" href="#"><i class="ti-eye"></i><span>Quick Shop</span></a>
                <a title="Wishlist" href="{{ route('add-to-wishlist', $product->slug) }}"><i class="ti-heart"></i><span>Add to Wishlist</span></a>
            </div>
        </div>
    </div>
    <div class="product-content">
        <h3><a href="{{ route('product-detail', $product->slug) }}">{{ $product->title }}</a></h3>
        @include('frontend.partials.product-rating', ['productId' => $product->id])
        <div class="product-price">
            <span class="shop-card__sale">${{ number_format($salePrice, 2) }}</span>
            @if($discount > 0)
                <del class="shop-card__was">${{ number_format($price, 2) }}</del>
            @endif
        </div>
        @if($inStock)
            <a class="shop-card__cta" href="{{ route('add-to-cart', $product->slug) }}">Add to Cart</a>
        @else
            <span class="shop-card__cta shop-card__cta--disabled" aria-disabled="true">Sold Out</span>
        @endif
    </div>
</div>
