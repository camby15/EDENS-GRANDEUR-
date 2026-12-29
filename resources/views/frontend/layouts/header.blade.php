<header class="header shop">
    <div class="middle-inner header-utility">
        <div class="container-fluid header-utility__inner">
            <div class="header-utility__row">
                <div class="header-utility__left">
                    <div class="mobile-nav"></div>
                    @include('frontend.layouts.logo', ['light' => true, 'gid' => 'headerBrand'])
                </div>

                <div class="header-utility__brand">
                    <a href="{{route('home')}}" class="site-wordmark">Edens Grandeur</a>
                </div>

                <div class="header-utility__right">
                    @auth
                        @if(Auth::user()->role=='admin')
                            <a href="{{route('admin')}}" class="header-action" target="_blank">
                                <span class="header-action__icon"><i class="ti-user"></i></span>
                                <span class="header-action__label">Account</span>
                            </a>
                        @else
                            <a href="{{route('user')}}" class="header-action" target="_blank">
                                <span class="header-action__icon"><i class="ti-user"></i></span>
                                <span class="header-action__label">Account</span>
                            </a>
                        @endif
                    @else
                        <a href="{{route('login.form')}}" class="header-action">
                            <span class="header-action__icon"><i class="ti-user"></i></span>
                            <span class="header-action__label">Login / Sign up</span>
                        </a>
                    @endauth
                    @php
                        $headerWishlist = auth()->check() ? Helper::getAllProductFromWishlist() : collect();
                        $headerCart = auth()->check() ? Helper::getAllProductFromCart() : collect();
                    @endphp
                    <div class="header-action shopping shopping--wishlist">
                        <a href="{{route('wishlist')}}" class="header-action__hit" title="Wishlist">
                            <span class="header-action__icon">
                                <i class="ti-heart"></i>
                                <span class="total-count">{{Helper::wishlistCount()}}</span>
                            </span>
                            <span class="header-action__label">Wishlist</span>
                        </a>
                        <div class="shopping-item">
                            <div class="dropdown-cart-header">
                                <span>{{ $headerWishlist->count() }} Items</span>
                                <a href="{{route('wishlist')}}">View Wishlist</a>
                            </div>
                            @auth
                                @if($headerWishlist->count() > 0)
                                    <ul class="shopping-list">
                                        @foreach($headerWishlist as $data)
                                            @continue(!$data->product)
                                            @php $photo = explode(',', $data->product->photo); @endphp
                                            <li>
                                                <a href="{{route('wishlist-delete',$data->id)}}" class="remove" title="Remove this item"><i class="fa fa-remove"></i></a>
                                                <a class="cart-img" href="{{route('product-detail',$data->product->slug)}}"><img src="{{ $photo[0] }}" alt="{{ $data->product->title }}"></a>
                                                <h4><a href="{{route('product-detail',$data->product->slug)}}">{{$data->product->title}}</a></h4>
                                                <p class="quantity"><span class="amount">{{ Helper::currency() }}{{number_format((float) $data->price, 2)}}</span></p>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="bottom">
                                        <div class="total">
                                            <span>Total</span>
                                            <span class="total-amount">{{ Helper::currency() }}{{number_format(Helper::totalWishlistPrice(), 2)}}</span>
                                        </div>
                                        <a href="{{route('cart')}}" class="btn animate">Cart</a>
                                    </div>
                                @else
                                    <p class="shopping-empty">Your wishlist is empty. Tap the heart on a product to save it here.</p>
                                    <div class="bottom">
                                        <a href="{{route('product-grids')}}" class="btn animate">Browse shop</a>
                                    </div>
                                @endif
                            @else
                                <p class="shopping-empty">Sign in to use your wishlist.</p>
                                <div class="bottom">
                                    <a href="{{route('login.form')}}" class="btn animate">Login</a>
                                </div>
                            @endauth
                        </div>
                    </div>
                    <div class="header-action shopping shopping--cart">
                        <a href="{{route('cart')}}" class="header-action__hit" title="Cart">
                            <span class="header-action__icon">
                                <i class="ti-shopping-cart"></i>
                                <span class="total-count">{{Helper::cartCount()}}</span>
                            </span>
                            <span class="header-action__label">Cart</span>
                        </a>
                        <div class="shopping-item">
                            <div class="dropdown-cart-header">
                                <span>{{ $headerCart->count() }} {{ $headerCart->count() === 1 ? 'Item' : 'Items' }}</span>
                                <a href="{{route('cart')}}">View Cart</a>
                            </div>
                            @if($headerCart->count() > 0)
                            <ul class="shopping-list">
                                @foreach($headerCart as $data)
                                    @continue(!$data->product)
                                    @php $photo = explode(',', $data->product->photo); @endphp
                                    <li>
                                        <a href="{{route('cart-delete',$data->id)}}" class="remove" title="Remove this item"><i class="fa fa-remove"></i></a>
                                        <a class="cart-img" href="{{ route('product-detail', $data->product->slug) }}"><img src="{{ $photo[0] }}" alt="{{ $data->product->title }}"></a>
                                        <h4><a href="{{ route('product-detail', $data->product->slug) }}">{{ $data->product->title }}</a></h4>
                                        <p class="quantity">{{$data->quantity}} × <span class="amount">{{ Helper::currency() }}{{number_format((float) $data->price, 2)}}</span></p>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="bottom">
                                <div class="total">
                                    <span>Total</span>
                                    <span class="total-amount">{{ Helper::currency() }}{{number_format(Helper::totalCartPrice(),2)}}</span>
                                </div>
                                <a href="{{route('checkout')}}" class="btn animate">{{ auth()->check() ? 'Checkout' : 'Login to checkout' }}</a>
                            </div>
                            @else
                            <p class="shopping-empty">Your cart is empty.</p>
                            <div class="bottom">
                                <a href="{{route('product-grids')}}" class="btn animate">Shop now</a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-inner">
        <div class="container">
            <div class="cat-nav-head">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="menu-area">
                            <nav class="navbar navbar-expand-lg">
                                <div class="navbar-collapse">
                                    <div class="nav-inner">
                                        <ul class="nav main-menu menu navbar-nav">
                                            <li class="{{Request::path()=='home' || Request::path()=='/' ? 'active' : ''}}"><a href="{{route('home')}}">Home</a></li>
                                            <li class="@if(Request::path()=='product-grids'||Request::path()=='product-lists')  active  @endif"><a href="{{route('product-grids')}}">Products</a><span class="new">New</span></li>
                                            {{Helper::getHeaderCategory()}}
                                            <li class="{{Request::path()=='blog' ? 'active' : ''}}"><a href="{{route('blog')}}">Blog</a></li>
                                            <li class="{{Request::path()=='about-us' ? 'active' : ''}}"><a href="{{route('about-us')}}">About Us</a></li>
                                            <li class="{{Request::path()=='contact' ? 'active' : ''}}"><a href="{{route('contact')}}">Contact Us</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
