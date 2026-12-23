@extends('layouts.user.user')
@section('title')
Details
@endsection
@section('content')
<main class="container py-4 py-lg-5">
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Order details</p>
            <h1 class="h2 mb-0">#{{ $order->id }}</h1>
        </div><span class="badge badge-soft">{{ $order->status }}</span>
    </div>
    <div class="panel mb-4">
        <p><strong>{{ $order->user->name}}</strong> {{ $order->created_at->format('Y:m:d') }}</p>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Unit price</th>
                        <th scope="col">Line total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->products as $product)
                    <tr>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->pivot->quantity }}</td>
                        <td>EGP {{ $product->pivot->price  }}</td>
                        <td>EGP {{ $product->pivot->quantity * $product->pivot->price }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-end">EGP {{ $order->shipping_cost }}</p>
        <p class="text-end fs-5 fw-bold"> EGP {{ $order->total }}</p>
    </div>
    <div class="panel">
        <h2 class="h5">Delivery details</h2>
        <p>
            {{ $order->recipient_name }}<br>
            {{ $order->shipping_address }}<br>
            {{ $order->shipping_city }}<br>
            Phone: {{ $order->phone }}<br>
            Cash on delivery
        </p>
    </div>
</main>
@endsection