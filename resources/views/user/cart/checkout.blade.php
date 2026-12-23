@extends('layouts.user.user')
@section('title')
checkout
@endsection
@section('content')

<main class="container py-4 py-lg-5">
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">One more step</p>
            <h1 class="h2 mb-0">Checkout</h1>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel">
                <h2 class="h5 mb-4">Shipping information</h2>

                <form action="{{ route('checkout.store') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="recipient_name">Full name</label>
                        <input class="form-control" id="recipient_name" name="recipient_name" type="text"
                            value="{{ old('recipient_name') }}">

                        @error('recipient_name')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="phone">Phone</label>
                        <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone') }}">
                        @error('phone')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-3">
                        <label class="form-label" for="shipping_city">City</label>
                        <input class="form-control" id="shipping_city" name="shipping_city" type="text"
                            value="{{ old('shipping_city') }}">
                        @error('shipping_city')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="shipping_address">Street address</label>
                        <input class="form-control" id="shipping_address" name="shipping_address" type="text"
                            value="{{ old('shipping_address') }}">

                        @error('shipping_address')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                    </div>

                    <p class="mb-4">
                        Payment method: <strong>Cash on delivery</strong>
                    </p>

                    <button type="submit" class="btn btn-primary">
                        Place order
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel">
                <h2 class="h5 mb-4">Order summary</h2>

                <p class="d-flex justify-content-between">
                    <span>Subtotal</span>
                    <span>EGP {{ $subtotal }}</span>
                </p>

                <p class="d-flex justify-content-between">
                    <span>Shipping</span>
                    <span>EGP {{ $shipping }}</span>
                </p>

                <hr>

                <p class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span>EGP {{ $total }}</span>
                </p>
            </div>
        </div>
    </div>
</main>

@endsection