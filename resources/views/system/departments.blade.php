@extends('layouts.app')
@section('content')
<h2 class="mb-4">Manage Departments</h2>
<div class="card mb-4"><div class="card-body">
    <form method="POST" action="{{ route('system.departments.store') }}" class="row g-3">
        @csrf
        <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Department Name" required></div>
        <div class="col-md-6"><input type="text" name="description" class="form-control" placeholder="Description"></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Add Department</button></div>
    </form>
</div></div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover"><thead class="table-light"><tr><th>ID</th><th>Name</th><th>Description</th><th>Users</th><th>Tickets</th><th>Actions</th></tr></thead><tbody>
        @foreach($departments as $dept)
        <tr>
            <td>{{ $dept->department_id }}</td>
            <td>{{ $dept->name }}</td>
            <td>{{ $dept->description }}</td>
            <td>{{ $dept->users_count }}</td>
            <td>{{ $dept->tickets_count }}</td>
            <td>
                <form method="POST" action="{{ route('system.departments.update', $dept) }}" class="d-inline">@csrf @method('PUT')<input type="text" name="name" value="{{ $dept->name }}" class="form-control form-control-sm d-inline-block w-auto"> <button class="btn btn-sm btn-outline-primary">Save</button></form>
                <form method="POST" action="{{ route('system.departments.delete', $dept) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</button></form>
            </td>
        </tr>
        @endforeach
    </tbody></table>
</div></div>
@endsection
