@extends('layouts.admin.admin')
@section('title')
users
@endsection
@section('content')
<main class="container py-4 py-lg-5">
    @include(
    'message.success'
    )
    <div class="section-top">
        <div>
            <p class="eyebrow mb-2">People</p>
            <h1 class="h2 mb-0">Users</h1>
        </div><a class="btn btn-primary" href="{{ route('users.create.admin') }}">+ Add user</a>
    </div>
    <div class="panel">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge badge-soft">{{ $user->role }}</span></td>


                        <td>
                            <div class="d-flex gap-2">

                                <a class="btn btn-sm btn-outline-primary"
                                    href="{{ route('users.edit.admin', $user->id) }}">
                                    Edit
                                </a>

                                <form action="{{ route('users.destroy.admin', $user->id) }}" method="POST">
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
                    <td>No Data Found</td>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection