@extends('layouts.user.user')

@section('title')
Shop
@endsection

@section('content')
<main class="container py-4 py-lg-5">

    @include('message.success')

    {{-- Products Header --}}
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">The collection</p>
            <h1 class="h2 mb-0">Shop essentials</h1>
        </div>
    </div>

    <p class="muted mb-4">
        Six everyday favorites. Prices in Egyptian pounds.
    </p>

    {{-- Products --}}
    <div class="row g-4">

        {{-- Product 1 --}}
        @forelse($products as $product)
        <div class="col-12 col-sm-6 col-lg-4">
            <article class="card product-card h-100">

                @if($product->image)
                <a href="{{ route('products.show', $product->id) }}">
                    <img src="{{ asset('storage/' .  $product->image) }}" class="card-img-top"
                        alt="{{ $product->image }}">
                </a>
                @endif

                <div class="card-body">
                    <p class="eyebrow">{{ $product->Category->name }}</p>

                    <h2 class="h5">
                        <a class="text-decoration-none text-dark" href="{{ route('products.show', $product->id) }}">
                            {{ $product->product_name }}
                        </a>
                    </h2>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="price">{{ $product->price }}</span>

                        <a class="btn btn-sm btn-outline-primary" href="{{ route('products.show', $product->id) }}">
                            View product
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
{{ $products->links() }}
@endsection