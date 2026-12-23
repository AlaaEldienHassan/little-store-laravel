@extends('layouts.user.user')

@section('title')
Home | Little Store
@endsection

@section('content')
<main class="container py-4 py-lg-5">

    @auth
    <div class="welcome-card">
        <div class="welcome-icon">
            <i class="bi bi-person-check-fill"></i>
        </div>

        <div class="welcome-content">
            <span>{{ __('messages.welcome_back') }}</span>
            <h3> {{__('messages.hello_user', ['name' => auth()->user()->name]) }} 👋</h3>
            <p>{{ __('messages.welcome_message') }}.</p>
        </div>
    </div>
    @endauth


    {{-- Hero Section --}}
    <section class="hero mb-5">
        <div class="row align-items-center g-4">

            <div class="col-md-7">
                <p class="eyebrow">The everyday collection</p>

                <h1>
                    Small things.<br>
                    Better days.
                </h1>

                <p class="mt-4 mb-4 muted">
                    A few good essentials for your desk, your home<br class="d-none d-md-block">
                    and wherever the day takes you.
                </p>

                <a href="{{ route('shop.index') }}" class="btn btn-primary px-4">
                    Explore the collection →
                </a>
            </div>

            <div class="col-md-5">
                <img src="{{  asset('storage/products/Wo0rDNbV3SLAWn2N1Gj0CXdrow7m9PRGJsJT6cHY.webp') }} "
                    alt="Little Store Product">
            </div>

        </div>
    </section>


    {{-- Products Section Header --}}
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Made for everyday</p>
            <h1 class="h2 mb-0">Find your next essential</h1>
        </div>

        <a href="{{ route('shop.index') }}">Shop all products →</a>
    </div>


    {{-- Products --}}
    <div class="row g-4">

        {{-- Product 1 --}}
        @forelse($products as $product)
        <div class="col-12 col-sm-6 col-lg-4">
            <article class="card product-card h-100">


                <a href="{{ route('products.show', $product->id) }}">
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top"
                        alt="{{ $product->image }}">
                </a>

                <div class="card-body">
                    <p class="eyebrow">{{ $product->category->name }}</p>

                    <h2 class="h5">
                        <a class="text-decoration-none text-dark" href="product-1.html">
                            {{ $product->product_name }}
                        </a>
                    </h2>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="price">EGP {{ $product->price }}</span>

                        <a class="btn btn-sm btn-outline-primary" href="product-1.html">
                            {{ __('messages.view product') }}
                        </a>
                    </div>

                </div>

            </article>
        </div>
        @empty

        <div class="col-12">
            <p class="text-center">No data found</p>
        </div>
        @endforelse
    </div>
</main>
@endsection