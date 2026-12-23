@extends('layouts.user.user')

@section('title')
Account
@endsection

@section('content')
<main class="container py-4 py-lg-5">
    @include('message.success')
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">Your account</p>
            <h1 class="h2 mb-0">{{ __('messages.profile') }}</h1>
        </div>
    </div>

    <div class="panel form-shell">

        <form action="{{ route('account.update') }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="name">Full name</label>
                <input class="form-control" id="name" name="name" type="text" value="{{ old('name', $user->name) }}">
                @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email"
                    value="{{ old('email', $user->email) }}">
                @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Save changes
            </button>
        </form>

        <hr>

        <a href="{{ route('orders.index') }}">My orders</a>

        <form action="{{ Route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-link p-0">Sign out preview</button>
        </form>


    </div>
</main>
@endsection