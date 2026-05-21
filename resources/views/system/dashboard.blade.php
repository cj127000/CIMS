@extends('layouts.app')
@section('content')
<h1 class="h2 fw-bold mb-4">All Tickets</h1>

<div class="row g-4 mb-5">
    <div class="col-md-3"><div class="stat-card text-center"><div class="text-secondary">Total</div><div class="stat-number">{{ $stats['total'] }}</div></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><div class="text-secondary">Open</div><div class="stat-number">{{ $stats['open'] }}</div></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><div class="text-secondary">Resolved</div><div class="stat-number">{{ $stats['resolved'] }}</div></div></div>
    <div class="col-md-3"><div class="stat-card text-center"><div class="text-secondary">Critical</div><div class="stat-number">{{ $stats['critical'] }}</div></div></div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3"><label class="form-label fw-semibold">Department</label><select name="department_id" class="form-select"><option value="">All</option>@foreach($departments as $d)<option value="{{ $d->department_id }}" {{ request('department_id')==$d->department_id?'selected':'' }}>{{ $d->name }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label fw-semibold">Status</label><select name="status" class="form-select"><option value="">All</option><option value="open" {{ request('status')=='open'?'selected':'' }}>Open</option><option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option><option value="resolved" {{ request('status')=='resolved'?'selected':'' }}>Resolved</option><option value="closed" {{ request('status')=='closed'?'selected':'' }}>Closed</option><option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Cancelled</option></select></div>
            <div class="col-md-2"><label class="form-label fw-semibold">Priority</label><select name="priority" class="form-select"><option value="">All</option><option value="low" {{ request('priority')=='low'?'selected':'' }}>Low</option><option value="medium" {{ request('priority')=='medium'?'selected':'' }}>Medium</option><option value="high" {{ request('priority')=='high'?'selected':'' }}>High</option><option value="critical" {{ request('priority')=='critical'?'selected':'' }}>Critical</option></select></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Search</label><input type="text" name="search" class="form-control" placeholder="Ref / Title" value="{{ request('search') }}"></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Apply</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Ref</th><th>User</th><th>Department</th><th>Title</th><th>Priority</th><th>Status</th><th>Created</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                <tr>
                    <td class="font-monospace">{{ $ticket->reference_number }}</td>
                    <td>{{ $ticket->user->name }}</td>
                    <td>{{ $ticket->department->name ?? 'N/A' }}</td>
                    <td>{{ $ticket->title }}</td>
                    <td><span class="badge priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td>
                    <td><span class="badge status-{{ $ticket->status }}">{{ $ticket->status === 'in_progress' ? 'In Progress' : ucfirst($ticket->status) }}</span></td>
                    <td>{{ $ticket->created_at->format('Y-m-d') }}</td>
                    <td><a href="{{ route('tickets.show', $ticket->ticket_id) }}" class="btn btn-sm btn-outline-primary rounded-pill">Review</a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5 text-muted">No tickets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top">{{ $tickets->appends(request()->query())->links() }}</div>
</div>

<style>
    .priority-critical { background-color: #ef4444; color: white; }
    .priority-high { background-color: #f59e0b; color: black; }
    .priority-medium { background-color: #3b82f6; color: white; }
    .priority-low { background-color: #10b981; color: white; }
    .status-open { background-color: #f59e0b; color: black; }
    .status-in_progress { background-color: #8b5cf6; color: white; }
    .status-resolved { background-color: #10b981; color: white; }
    .status-closed { background-color: #64748b; color: white; }
    .status-cancelled { background-color: #94a3b8; color: white; }
</style>
@endsection
