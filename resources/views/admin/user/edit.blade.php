@extends('layouts.admin.admin')
@section('title')
Create User
@endsection

@section('content')
<main class="container py-4 py-lg-5">
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">People</p>
            <h1 class="h2 mb-0">Add user</h1>
        </div>
    </div>
    <div class="panel form-shell">

        <form action="{{ route('users.update.admin', $user->id)  }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" id="name" name="name" type="text" value="{{ old('name') . $user->name }}">
                @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email"
                    value="{{ old('email') . $user->email }}">
                @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" id="password" name="password" type="password">
                @error('password')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="role">Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : ''}}>Customer
                    </option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : ''}}>Admin</option>
                </select>
                @error('role')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update user</button>
            <a class="btn btn-light" href="{{ route('users.index.admin') }}">Cancel</a>
        </form>
    </div>
</main>
@endsection