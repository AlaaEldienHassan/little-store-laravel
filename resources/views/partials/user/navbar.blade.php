<nav class="navbar navbar-expand-lg">
    <div class="container py-2">

        {{-- Brand --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            little store<span class="fw-normal fs-6">.</span>
        </a>

        {{-- Mobile Toggle --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Navigation Links --}}
        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav mx-auto gap-lg-2">

                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('home') }}">
                        {{ __('messages.home') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shop.index') }}">
                        {{ __('messages.shop') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('orders.index') }}">
                        {{ __('messages.my_orders') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('account.index') }}">
                        {{ __('messages.account') }}
                    </a>
                </li>

                @if (app()->getLocale() == 'en')

                <li>
                    <a href="{{ route('lang', 'ar') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
                        <i class="bi bi-globe me-1"></i>
                        العربية
                    </a>
                </li>

                @else

                <li>
                    <a href="{{ route('lang', 'en') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
                        <i class="bi bi-globe me-1"></i>
                        English
                    </a>
                </li>

                @endif

            </ul>

            {{-- User Actions --}}
            <div class="d-flex gap-2 py-2">

                <a class="btn btn-outline-primary btn-sm cart-btn" href="{{ route('cart.index') }}">
                    <i class="bi bi-bag"></i>
                    <span>{{ __('messages.cart') }}</span>
                </a>

                @if (!auth()->check())

                <a class="btn btn-primary btn-sm" href="{{ route('login') }}">
                    {{ __('messages.login') }}
                </a>

                <a class="btn btn-primary btn-sm" href="{{ route('register') }}">
                    {{ __('messages.register') }}
                </a>

                @else

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-btn">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>{{ __('messages.logout') }}</span>
                    </button>
                </form>

                @endif

            </div>

        </div>
    </div>
</nav>
```