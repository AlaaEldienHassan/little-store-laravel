@extends('layouts.admin.admin')
@section('title')
categories
@endsection
@section('content')
<main class="container py-4 py-lg-5">
    @include('message.success')
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Catalog</p>
            <h1 class="h2 mb-0">Categories</h1>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-8 panel">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Category</th>
                            <th scope="col">Products Count</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cate)
                        <tr>
                            <td>{{ $cate->name }}</td>
                            <td>{{ $cate->products->count()}}</td>
                            <td>
                                <form action="{{ route('category.delete.admin', $cate->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <td>Not Found Data</td>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel">
                <h2 class="h5 mb-4">Add category</h2>
                <form action="{{ route('category.store.admin') }}" method="post">
                    @csrf
                    <div class="mb-3"><label class="form-label" for="name">Category name</label><input
                            class="form-control" id="name" name="name" type="text" value="">
                        @error('name')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Save category</button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection