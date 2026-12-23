<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home | Little Store')</title>
    <link rel="stylesheet" href="{{asset('assets')}}/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="{{asset('assets')}}/css/style.css">
</head>

<body>

    @include('partials.user.navbar')

    @yield('content')

    @include('partials.user.footer')