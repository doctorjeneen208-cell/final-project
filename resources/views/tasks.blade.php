@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h1>Task List App</h1>

    <div class="offset-md-2 col-md-8">

        <!-- FORM (Create / Update) -->
        <div class="card">

            @if (isset($task))
                <div class="card-header">
                    Update Task
                </div>

                <div class="card-body">

                    <form action="{{ url('update/'.$task->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Task</label>
                            <input type="text" name="name" id="task-name" class="form-control @error('name') is-invalid @enderror" value="" >
                        </div>
                        @error('name')
                                    <div class="alert alert-danger">{{ $message }}</div>
                              @enderror

                        <button type="submit" class="btn btn-primary">
                            Update Task
                        </button>

                    </form>

                </div>

            @else
                <div class="card-body">

    <form action="{{ url('create') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Task</label>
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

        <button type="submit" class="btn btn-primary">
            Add Task
        </button>

    </form>

</div>
@endif

        <!-- TASK LIST -->
        <div class="card mt-4">

            <div class="card-header">
                Current Tasks
            </div>

            <div class="card-body">

                <table class="table table-striped">

                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($tasks as $task)
                        <tr>

                            <td>{{ $task->name }}</td>

                            <td>

                                <!-- DELETE -->
                                <form action="{{ url('delete/'.$task->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        Delete
                                    </button>
                                </form>

                                <!-- EDIT -->
                                <a href="{{ url('edit/'.$task->id) }}" class="btn btn-info">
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
