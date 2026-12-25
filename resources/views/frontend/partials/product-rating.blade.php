@php
    $rating = $rating ?? Helper::productRating($productId);
    $avg = (float) ($rating['avg'] ?? 0);
    $count = (int) ($rating['count'] ?? 0);
    $filled = (int) round($avg);
@endphp
<div class="shop-rating" aria-label="{{ $count ? 'Rated '.$avg.' out of 5 from '.$count.' reviews' : 'No reviews yet' }}">
    <span class="shop-rating__stars" aria-hidden="true">
        @for($i = 1; $i <= 5; $i++)
            <i class="fa {{ $count && $filled >= $i ? 'fa-star' : 'fa-star-o' }}"></i>
        @endfor
    </span>
    @if($count)
        <span class="shop-rating__meta">{{ number_format($avg, 1) }} ({{ $count }})</span>
    @elseif(!empty($showEmpty))
        <span class="shop-rating__meta">No reviews yet</span>
    @endif
</div>
