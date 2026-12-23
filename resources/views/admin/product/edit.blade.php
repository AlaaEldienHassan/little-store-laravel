@extends('layouts.admin.admin')
@section('title')
create product
@endsection
@section('content')
<main class="container py-4 py-lg-5">
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Catalog</p>
            <h1 class="h2 mb-0">Add product</h1>
        </div><a href="{{ route('products.index.admin') }}">← Products</a>
    </div>
    <div class="panel">

        <form action="{{ route('products.update.admin', $product->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-8">

                    <div class="mb-3">
                        <label class="form-label" for="name">Product name</label>
                        <input class="form-control" id="name" name="product_name" type="text"
                            value="{{ old('product_name', $product->product_name) }}">
                        @error('product_name')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="category_id">Category</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option>select category</option>
                            @foreach ($categories as $cate)
                            <option value="{{ $cate->id }}"
                                {{ old('category_id', $product->category_id) == $cate->id ? 'selected' : '' }}>
                                {{ $cate->name }}
                            </option>

                            @endforeach
                        </select>

                        @error('category_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="description" name="description" class="form-control"
                            rows="4">{{ old('description', $product->description) }}</textarea>
                    </div>

                </div>

                <div class="col-md-4">

                    <div class="mb-3">
                        <label class="form-label" for="price">Price (EGP)</label>
                        <input class="form-control" id="price" name="price" type="number" min="0" step="0.01"
                            value="{{ old('price', $product->price) }}">
                        @error('price')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="stock">Stock</label>
                        <input class="form-control" id="stock" name="stock" type="number" min="0" step="1"
                            value="{{ old('stock', $product->stock) }}">
                        @error('stock')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="image">Product image</label>
                        <input class="form-control" id="image" name="image" type="file">
                        @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}">
                        @endif
                    </div>

                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a class="btn btn-light" href="{{ route('products.index.admin') }}">Cancel</a>
        </form>

    </div>
</main>
@endsection