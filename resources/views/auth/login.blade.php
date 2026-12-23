@extends('layouts.user.user')
@section('title')
Login
@endsection
@section('content')
<main class="container py-4 py-lg-5">
    <div class="form-shell panel">
        @include('message.errors')
        <p class="eyebrow">Little store</p>
        <h1 class="h2 mb-4">Welcome back</h1>
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>

                <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>

                <input class="form-control" id="password" name="password" type="password">
            </div>

            <button type="submit" class="btn btn-primary">
                Sign in
            </button>
        </form>
        <hr><a href="{{ route('register') }}">New here? Create an account</a>
    </div>
</main>
@endsection