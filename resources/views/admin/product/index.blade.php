@extends('layouts.admin.admin')
@section('title')
products
@endsection
@section('content')
<main class="container py-4 py-lg-5">
    @include('message.success')
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Catalog</p>
            <h1 class="h2 mb-0">Products</h1>
        </div><a class="btn btn-primary" href="{{ route('products.create.admin') }}">+ Add product</a>
    </div>

    <div class="panel">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Product</th>
                        <th scope="col">Category</th>
                        <th scope="col">Price</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td><img class="thumb me-2" src="{{ asset('storage/' . $product->image)  }}"
                                alt="">{{ $product->name }}
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <a class="btn btn-sm btn-outline-primary"
                                    href="{{ route('products.edit.admin', $product->id) }}">
                                    Edit
                                </a>

                                <form action="{{ route('products.delete.admin', $product->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <td colspan="5">Not Found Data</td>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</main>

@endsection