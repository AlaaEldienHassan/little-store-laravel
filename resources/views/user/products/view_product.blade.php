@extends('layouts.user.user')

@section('title')
View Product
@endsection

@section('content')
<main class="container py-4 py-lg-5">

    @include('message.success')
    @include('message.errors')

    <p class="mb-4">
        <a href="{{ route('shop.index') }}">Shop</a> / Everyday Backpack
    </p>

    <div class="row g-5">
        @if($product->image)
        <div class="col-md-6">
            <img class="detail-img" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->image }}">
        </div>
        @endif

        <div class="col-md-6">

            <p class="eyebrow">{{ $product->category->name }}</p>

            <h1>{{ $product->product_name }}</h1>

            <p class="fs-3 price my-4">
                {{ $product->price }}
            </p>

            <p class="muted">
                {{ $product->description }}
            </p>

            <span class="badge badge-soft mb-4">
                stock: {{ $product->stock }}
            </span>

            <form action="{{ route('cart.store', $product->id) }}" method="post">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="quantity">
                        Quantity
                    </label>

                    <input class="form-control" id="quantity" name="quantity" type="number" min="1" step="1" value="1">
                    @error('quantity')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Add to cart
                </button>
            </form>

            <hr class="my-4">

            <p class="small muted">
                Delivery: EGP 50 per order
                <br>
                Payment: cash on delivery
            </p>

            <a href="{{route('cart.index')}}">
                View sample cart →
            </a>

        </div>

    </div>

</main>
@endsection