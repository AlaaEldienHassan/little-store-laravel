@extends('layouts.user.user')
@section('title')
Rgister
@endsection
@section('content')
<main class="container py-4 py-lg-5">
    <div class="form-shell panel">

        <p class="eyebrow">Little store</p>
        <h1 class="h2 mb-4">Create an account</h1>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="name">Full name</label>
                <input class="form-control" name="name" type="text" value="{{ old('name') }}">
                @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control" name="email" type="email" value="{{ old('email') }}" .>

                @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" id="password" name="password" type="password" .>
                @error('password')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password_confirmation">Confirm password</label>
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" .>
                @error('password_confirmation')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Create account
            </button>
        </form>

        <hr>

        <a href="{{ route('login') }}">
            Already have an account? Sign in
        </a>

    </div>
</main>
@endsection