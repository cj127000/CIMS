@extends('layouts.app')
@section('content')
<h2 class="mb-4">Manage Users</h2>

<!-- Add User Form -->
<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Add New User</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('system.users.store') }}" class="row g-3">
            @csrf
            <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
            <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
            <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
            <div class="col-md-2"><input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Add User</button></div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $user->role)) }}</td>
                    <td>{{ $user->department->name ?? 'None' }}</td>
                    <td>
                        <!-- Update Form -->
                        <form method="POST" action="{{ route('system.users.update', $user) }}" class="d-inline">
                            @csrf
                            @method('PUT')
                            <select name="role" class="form-select form-select-sm d-inline-block w-auto">
                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                <option value="dept_admin" {{ $user->role == 'dept_admin' ? 'selected' : '' }}>Dept Admin</option>
                                <option value="system_admin" {{ $user->role == 'system_admin' ? 'selected' : '' }}>System Admin</option>
                            </select>
                            <select name="department_id" class="form-select form-select-sm d-inline-block w-auto">
                                <option value="">No Department</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->department_id }}" {{ $user->department_id == $dept->department_id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                        </form>

                        <!-- Delete Form -->
                        <form method="POST" action="{{ route('system.users.delete', $user) }}" class="d-inline" onsubmit="return confirm('Delete this user?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $users->links() }}</div>
</div>
@endsection
