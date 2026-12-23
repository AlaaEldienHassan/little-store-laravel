@extends('layouts.user.user')
@section('title')
Orders
@endsection
@section('content')
<!-- PAGE CONTENT START -->
<main class="container py-4 py-lg-5">
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Your account</p>
            <h1 class="h2 mb-0">My orders</h1>
        </div>
    </div>
    <div class="panel">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Order</th>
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
                        <td>{{ $order->User->name }}</td>
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                        <td><span class="badge badge-warm">{{ $order->status }}</span></td>
                        <td>{{ $order->total }}</td>
                        <td><a href="{{ route('orders.show', $order->id)}}">Details
                                →</a></td>
                    </tr>
                    @empty
                    <td colspan="3">No Data found</td>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection