<!DOCTYPE html>
<html lang="en">
<head>
	@include('frontend.layouts.head')
</head>
<body class="js fm-store @yield('body-class')">

	<div class="preloader" aria-hidden="true">
		<div class="preloader-inner">
			<div class="preloader-icon">
				<span></span>
				<span></span>
			</div>
		</div>
	</div>
	<script>
		window.addEventListener('DOMContentLoaded', function () {
			var el = document.querySelector('.preloader');
			if (el) { el.style.display = 'none'; }
			document.body.classList.remove('no-scroll');
		});
	</script>

	@include('frontend.layouts.notification')
	@include('frontend.layouts.header')
	@yield('main-content')
	@include('frontend.layouts.footer')

</body>
</html>
