@extends('layouts.app')
@section('content')
<h2 class="mb-4">Pending Department Admin Requests</h2>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr><th>Name</th><th>Email</th><th>Requested On</th><th>Assign Department</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($pending as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <form method="POST" action="{{ route('system.approve', $user) }}" class="d-inline">
                            @csrf
                            <select name="department_id" class="form-select form-select-sm d-inline-block w-auto" required>
                                <option value="">Select department</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->department_id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('system.reject', $user) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject request? User will become regular user.')">Reject</button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-5">No pending requests.\(1) If none appear, register as department admin first.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
