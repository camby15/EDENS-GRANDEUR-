@php
	$settingsRow = DB::table('settings')->first();
	$footerTagline = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode(str_replace('&nbsp;', ' ', optional($settingsRow)->short_des ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
	$footerPhone = trim((string) optional($settingsRow)->phone);
	$footerEmail = trim((string) optional($settingsRow)->email);
	$footerAddress = trim((string) optional($settingsRow)->address);
@endphp

<footer class="fm-footer">
	<div class="fm-footer__top">
		<div class="container">
			<div class="fm-footer__grid" style="grid-template-columns: 1.6fr 1fr 1fr 1fr 1.3fr;">
				<div class="fm-footer__brand">
					<div class="fm-footer__logo">
						@include('frontend.layouts.logo', ['light' => true, 'gid' => 'footerBrand'])
					</div>
					@if($footerTagline !== '')
						<p class="fm-footer__tagline">{{ $footerTagline }}</p>
					@endif
					<a class="fm-footer__btn" href="{{ route('product-grids') }}">Shop the collection</a>
				</div>

				<div class="fm-footer__col">
					<h4>Shop</h4>
					<ul>
						<li><a href="{{ route('product-grids') }}">All Products</a></li>
						<li><a href="{{ route('cart') }}">My Cart</a></li>
						<li><a href="{{ route('wishlist') }}">Wishlist</a></li>
						<li><a href="{{ route('blog') }}">Journal</a></li>
					</ul>
				</div>

				<div class="fm-footer__col">
					<h4>Information</h4>
					<ul>
						<li><a href="{{ route('about-us') }}">About Us</a></li>
						<li><a href="{{ route('contact') }}">Contact Us</a></li>
						<li><a href="#">FAQ</a></li>
						<li><a href="#">Help</a></li>
						<li><a href="#">Terms &amp; Conditions</a></li>
					</ul>
				</div>

				<div class="fm-footer__col">
					<h4>Customer Care</h4>
					<ul>
						<li><a href="#">Payment Methods</a></li>
						<li><a href="#">Shipping</a></li>
						<li><a href="#">Returns</a></li>
						<li><a href="#">Money-back</a></li>
						<li><a href="#">Privacy Policy</a></li>
					</ul>
				</div>

				<div class="fm-footer__col fm-footer__contact">
					<h4>Get In Touch</h4>
					<ul>
						@if($footerAddress !== '')
							<li>
								<i class="fa fa-map-marker" aria-hidden="true"></i>
								<span>{{ $footerAddress }}</span>
							</li>
						@endif
						@if($footerPhone !== '')
							<li>
								<i class="fa fa-phone" aria-hidden="true"></i>
								<a href="tel:{{ $footerPhone }}">{{ $footerPhone }}</a>
							</li>
						@endif
						@if($footerEmail !== '')
							<li>
								<i class="fa fa-envelope" aria-hidden="true"></i>
								<a href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a>
							</li>
						@endif
					</ul>
					<a class="fm-footer__link-strong" href="{{ route('contact') }}">Need help with an order &rarr;</a>
				</div>
			</div>
		</div>
	</div>

	<div class="fm-footer__bottom">
		<div class="container">
			<div class="fm-footer__bottom-inner">
				<p class="fm-footer__copy">&copy; {{ date('Y') }} Edens Grandeur. All rights reserved.</p>
				<img class="fm-footer__payments" src="{{ asset('backend/img/payments.png') }}" alt="Accepted payment methods">
			</div>
		</div>
	</div>
</footer>

<script src="{{asset('frontend/js/jquery.min.js')}}"></script>
<script src="{{asset('frontend/js/jquery-migrate-3.0.0.js')}}"></script>
<script src="{{asset('frontend/js/jquery-ui.min.js')}}"></script>
<script src="{{asset('frontend/js/popper.min.js')}}"></script>
<script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
<script src="{{asset('frontend/js/slicknav.min.js')}}"></script>
<script src="{{asset('frontend/js/owl-carousel.js')}}"></script>
<script src="{{asset('frontend/js/nicesellect.js')}}"></script>
<script src="{{asset('frontend/js/scrollup.js')}}"></script>
<script src="{{asset('frontend/js/isotope/isotope.pkgd.min.js')}}"></script>
<script src="{{asset('frontend/js/magnific-popup.js')}}"></script>
<script src="{{asset('frontend/js/flex-slider.js')}}"></script>
<script src="{{asset('frontend/js/finalcountdown.min.js')}}"></script>
<script src="{{asset('frontend/js/active.js')}}"></script>

@stack('scripts')
<script>
	setTimeout(function(){
	  $('.alert').slideUp();
	},5000);
	$(function() {
		$("ul.dropdown-menu [data-toggle='dropdown']").on("click", function(event) {
			event.preventDefault();
			event.stopPropagation();
			$(this).siblings().toggleClass("show");
			if (!$(this).next().hasClass('show')) {
				$(this).parents('.dropdown-menu').first().find('.show').removeClass("show");
			}
			$(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function(e) {
				$('.dropdown-submenu .show').removeClass("show");
			});
		});
	});
</script>
