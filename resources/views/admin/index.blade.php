@extends('layouts.admin.admin')
@section('title')
Overview | Little Store
@endsection

@section('content')
<main class="container py-4 py-lg-5">
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Store
                management</p>
            <h1 class="h2 mb-0">Overview</h1>
        </div><a class="btn btn-primary" href="{{ route('products.create.admin') }}">+ Add
            product</a>
    </div>
    <div class="row g-3 mb-5">
        <div class="col-6 col-lg-3">
            <div class="panel">
                <p class="muted mb-1">Products</p>
                <div class="stat-number">{{ $products }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="panel">
                <p class="muted mb-1">Customers</p>
                <div class="stat-number">{{ $users }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="panel">
                <p class="muted mb-1">Orders</p>
                <div class="stat-number">{{ $orders }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="panel">
                <p class="muted mb-1">Order value</p>
                <div class="stat-number">EGP {{ $total }}</div>
            </div>
        </div>
    </div>
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Latest activity</p>
            <h1 class="h2 mb-0">Recent orders</h1>
        </div><a href="{{ route('orders.index.admin') }}">View all →</a>
    </div>
    <div class="panel">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Order_id</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Total</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                        <td><span class="badge badge-warm">{{ $order->status }}</span></td>
                        <td>{{ $order->total }}</td>
                        <td><a href="{{ route('orders.show.admin', $order->id) }}">Details →</a></td>
                    </tr>
                    @empty
                    <td> No Data Found</td>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection