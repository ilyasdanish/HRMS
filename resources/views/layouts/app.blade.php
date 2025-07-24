<!DOCTYPE html>
<html lang="en" class="h-100 loader">
<head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="robots" content="noindex, nofollow" />

    <meta name="description" content="">

    <meta name="author" content="Ilyas Yaqoob">

    <link rel="icon" href="https://www.enttec.com/wp-content/uploads/2018/07/cropped-cropped-ENTTEC-Logo-32x32.png" sizes="32x32">
    <link rel="icon" href="https://www.enttec.com/wp-content/uploads/2018/07/cropped-cropped-ENTTEC-Logo-192x192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="https://www.enttec.com/wp-content/uploads/2018/07/cropped-cropped-ENTTEC-Logo-180x180.png">
    <meta name="msapplication-TileImage" content="https://www.enttec.com/wp-content/uploads/2018/07/cropped-cropped-ENTTEC-Logo-270x270.png">
    <title>ENTTEC - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite('resources/js/app.js')
    @yield('custom-stylesheets')
    @yield('custom-scripts-head')
</head>
@auth
    @php
        $user = auth()->user();
        $roleClass = '';

        $dashboardType = request()->cookie('dashboardType', 'manager'); // Default to 'employee' if no cookie

        if ($user && $user->roles->contains('color', 'admin') && $dashboardType == 'manager') {
            $roleClass = 'supper-admin';
        }
    @endphp

    <body class="fixed sidebar-mini user-loggedIn {{ $roleClass }} {{ $user->roles->pluck('name') }}">
@endauth
@guest
    <body class="fixed sidebar-mini">
@endguest

@include('partials.errors')
    <!-- Page Loader -->
<div class="page-loader-wrapper" style="    z-index: 99999999;
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    width: 100%;
    height: 100%;
    background: #eee;
    overflow: hidden;
    text-align: center;">
    <div class="loader">
        <div class="preloader">
            <div class="spinner-layer pl-green">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div>
                <div class="circle-clipper right">
                    <div class="circle"></div>
                </div>
            </div>
        </div>
        <p>Please wait</p>
    </div>
</div>
<!-- #END# Page Loader -->
<div class="wrapper">
    @auth
        @if( $roleClass ==  'supper-admin' )
            @include('partials.sidebar')
        @else
            @include('partials.employee-sidebar')
        @endif
        <!-- Page Content  -->
        <div class="content-wrapper">
            <div class="main-content">
                @include('partials.header')
                <div class="body-content">
    @endauth

                    @yield('main-content')
    @auth
                </div><!--/.body content-->
            </div><!--/.main content-->
        </div> <!--/.wrapper-->
    @endauth

        @include('partials.footer')
</div>
@yield('custom-scripts-tail')
</body>
</html>
