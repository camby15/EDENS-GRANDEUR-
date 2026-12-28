<section class="home-search">
    <div class="container">
        <form class="home-search__form" method="POST" action="{{ route('product.search') }}">
            @csrf
            <input name="search" type="search" placeholder="Search products..." aria-label="Search products">
            <button type="submit" class="home-search__btn" aria-label="Search">
                <i class="ti-search"></i>
            </button>
        </form>
    </div>
</section>
