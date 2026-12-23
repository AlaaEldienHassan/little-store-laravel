
@extends('layouts.admin.admin')

@section('title')
Order Details
@endsection

@section('content')
<main class="container py-4 py-lg-5">

    {{-- Order Header --}}
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Order details</p>
            <h1 class="h2 mb-0">Order #{{ $order->id }}</h1>
        </div>

        <span class="badge badge-soft">{{ $order->status }}</span>
    </div>

    {{-- Order Information --}}
    <div class="panel mb-4">

        <p>
            <strong>{{ $order->user->name }}</strong>
            · {{ $order->created_at->format('Y-m-d') }}
        </p>

        {{-- Products Table --}}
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

                        <td>
                            EGP {{ number_format($product->pivot->price, 2) }}
                        </td>

                        <td>
                            EGP {{ number_format($product->pivot->quantity * $product->pivot->price, 2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        {{-- Order Totals --}}
        <div class="text-end">
            <p>
                Shipping:
                EGP {{ number_format($order->shipping_cost, 2) }}
            </p>

            <p class="fs-5 fw-bold">
                Total:
                EGP {{ number_format($order->total, 2) }}
            </p>
        </div>

    </div>

    {{-- Delivery Details --}}
    <div class="panel">
        <h2 class="h5">Delivery details</h2>

        <p>
            {{ $order->recipient_name }}<br>
            {{ $order->shipping_city }}<br>
            {{ $order->phone }}
        </p>
    </div>

    {{-- Update Order Status --}}
    <div class="panel mt-4">

        <h2 class="h5 mb-3">Update order status</h2>

        <form action="{{ route('orders.update.admin', $order->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label" for="status">
                    Order status
                </label>

                <select class="form-select" id="status" name="status">
                    @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                    <option value="{{ $status }}"
                        {{ $order->status == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Save status
            </button>

        </form>

        {{-- Delete Order --}}
        <form action="{{ route('orders.destroy', $order->id) }}"
              method="POST"
              class="mt-3">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger"
                    onclick="return confirm('Are you sure you want to permanently delete this order?')">
                Delete Order
            </button>

        </form>

    </div>

</main>
@endsection
