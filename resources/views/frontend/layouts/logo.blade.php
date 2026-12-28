@php
    $light = $light ?? false;
    $gid = $gid ?? 'brand';
@endphp
<a href="{{ route('home') }}" class="site-brand{{ $light ? ' site-brand--light' : '' }}" aria-label="Edens Grandeur home">
    <span class="site-brand__mark" aria-hidden="true">
        <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="{{ $gid }}Grad" x1="6" y1="2" x2="44" y2="46" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#EAB308"/>
                    <stop offset="1" stop-color="#A16207"/>
                </linearGradient>
            </defs>
            <rect width="48" height="48" rx="14" fill="url(#{{ $gid }}Grad)"/>
            <text x="24" y="30" text-anchor="middle" font-family="Cormorant Garamond, Georgia, serif" font-size="18" font-weight="700" fill="#1C1917">EG</text>
        </svg>
    </span>
    <span class="site-brand__textwrap">
        <span class="site-brand__word">EDENS</span>
        <span class="site-brand__tag">Grandeur</span>
    </span>
</a>
