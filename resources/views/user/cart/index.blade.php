@extends('layouts.user.user')
@section('title')
Cart
@endsection
@section('content')
<main class="container py-4 py-lg-5">
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Your selection</p>
            <h1 class="h2 mb-0">Shopping cart</h1>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-8 panel">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart_items as $item)
                        <tr>
                            @if ($item->product->image)

                            <td><img class="thumb me-2" src="{{ asset('storage/' . $item->product->image) }}"
                                    alt="">{{ $item->product->product_name }}</td>
                            @endif
                            <td>{{ $item->product->price }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>
                                <form action="{{ route('cart.delete', $item->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>

                        @endforeach
                    </tbody>
                </table>
            </div><a href="{{ route('shop.index') }}">← Continue shopping</a>
        </div>
        <div class="col-lg-4">
            <div class="panel">
                <h2 class="h5 mb-4">Order summary</h2>
                <p class="d-flex justify-content-between"><span>Subtotal</span><span>EGP {{ $subtotal }}</span></p>
                <p class="d-flex justify-content-between"><span>Shipping</span><span>EGP {{ $shipping }}</span></p>
                <hr>
                <p class="d-flex justify-content-between fw-bold"><span>Total</span><span>EGP {{ $total }}</span></p><a
                    class="btn btn-primary w-100 mt-3" href="{{ route('checkout') }}">Continue to checkout</a>
            </div>
        </div>
    </div>
</main>
@endsection