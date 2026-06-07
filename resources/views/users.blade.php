@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>User Management System</h1>

    <div class="offset-md-2 col-md-8">

        <!-- FORM (Create / Update) -->
        <div class="card">

            @if(isset($user))

                <div class="card-header">
                    Update User
                </div>

                <div class="card-body">

                    <form action="{{ url('user/update') }}" method="POST">
                        @csrf

                        <input type="hidden" name="id" value="{{ $user->id }}">

                        <div class="mb-3">
                            <label class="form-label">User Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ $user->name }}">
                        </div>

                        @error('name')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ $user->email }}">
                        </div>

                        @error('email')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror

                        <button type="submit" class="btn btn-primary">
                            Update User
                        </button>

                    </form>

                </div>

            @else

                <div class="card-header">
                    New User
                </div>

                <div class="card-body">

                    <form action="{{ url('user/create') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">User Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}">
                        </div>

                        @error('name')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}">
                        </div>

                        @error('email')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror

                        <button type="submit" class="btn btn-primary">
                            Add User
                        </button>

                    </form>

                </div>

            @endif

        </div>

        <!-- USERS LIST -->
        <div class="card mt-4">

            <div class="card-header">
                Current Users
            </div>

            <div class="card-body">

                <table class="table table-striped">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($users as $user)

                        <tr>

                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>

                            <td>

                                <form action="{{ url('user/delete/'.$user->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf

                                    <button type="submit" class="btn btn-danger">
                                        Delete
                                    </button>
                                </form>

                                <a href="{{ url('user/edit/'.$user->id) }}"
                                   class="btn btn-info">
                                    Edit
                                </a>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>
@endsection
