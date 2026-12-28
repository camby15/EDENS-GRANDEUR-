<!-- Meta Tag -->
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
@yield('meta')
<!-- Title Tag  -->
<title>@yield('title')</title>
<!-- Favicon -->
<link rel="icon" href="{{ asset('images/edens-grandeur-logo.svg') }}">
<!-- Web Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Montserrat:wght@400;500;600&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- StyleSheet -->
<link rel="manifest" href="/manifest.json">
<link rel="stylesheet" href="{{asset('frontend/css/bootstrap.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/font-awesome.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/themify-icons.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/niceselect.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/owl-carousel.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/slicknav.min.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/storefront.css')}}?v=1">
<link rel="stylesheet" href="{{asset('frontend/css/edens-storefront.css')}}?v=4">
<link rel="stylesheet" href="{{asset('frontend/css/magnific-popup.min.css')}}" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{asset('frontend/css/jquery.fancybox.min.css')}}" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{asset('frontend/css/animate.css')}}" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{asset('frontend/css/flex-slider.min.css')}}" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{asset('frontend/css/jquery-ui.css')}}" media="print" onload="this.media='all'">
<noscript>
<link rel="stylesheet" href="{{asset('frontend/css/magnific-popup.min.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/jquery.fancybox.min.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/animate.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/flex-slider.min.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/jquery-ui.css')}}">
</noscript>
<style>
    .dropdown-submenu { position: relative; }
    .dropdown-submenu>a:after {
        content: "\f0da";
        float: right;
        border: none;
        font-family: 'FontAwesome';
    }
    .dropdown-submenu>.dropdown-menu {
        top: 0;
        left: 100%;
        margin-top: 0px;
        margin-left: 0px;
    }
</style>
@stack('styles')
