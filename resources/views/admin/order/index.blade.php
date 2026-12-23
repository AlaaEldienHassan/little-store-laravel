@extends('layouts.admin.admin')
@section('title')
orders
@endsection
@section('content')
<main class="container py-4 py-lg-5">
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Sales</p>
            <h1 class="h2 mb-0">Orders</h1>
        </div>
    </div>
    <div class="panel">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Order_Id</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Total</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                        <td><span class="badge badge-warm">{{ $order->status }}</span></td>
                        <td>{{ $order->total }}</td>
                        <td><a href="{{ route('orders.show.admin', $order->id) }}">Details →</a></td>
                    </tr>
                    @empty
                    <td>
                        data not found
                    </td>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection