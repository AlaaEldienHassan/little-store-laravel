<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Overview | Little Store')</title>
    <link rel="stylesheet" href="{{asset('assets')}}/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="{{asset('assets')}}/css/style.css">
</head>

<body>



    @include('partials.admin.sidebar')

    <div class="admin-main">

        <!-- Topbar -->
        <div class="topbar">
            <div class="admin-info">

                <span class="user-icon">♙</span>

                <div class="admin-details">
                    <h6>{{ auth()->user()->name }}</h6>
                    <small class="admin-email">{{ auth()->user()->email }}</small>
                    <small class="admin-role">Administrator</small>
                </div>

            </div>
        </div>

        <!-- Page Content -->
        <main class="admin-content">

            @yield('content')

            @include('partials.admin.footer')

        </main>

    </div>

</body>