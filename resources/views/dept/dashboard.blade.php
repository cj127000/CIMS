@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h2>Department Tickets</h2><span class="text-muted">{{ Auth::user()->department->name ?? 'Your Department' }}</span></div>
<div class="row g-4 mb-5">
    <div class="col-md-3"><div class="card text-center p-3"><h5>Total</h5><div class="display-6 fw-bold">{{ $stats['total'] }}</div></div></div>
    <div class="col-md-3"><div class="card text-center p-3"><h5>Open</h5><div class="display-6 fw-bold">{{ $stats['open'] }}</div></div></div>
    <div class="col-md-3"><div class="card text-center p-3"><h5>Resolved</h5><div class="display-6 fw-bold">{{ $stats['resolved'] }}</div></div></div>
    <div class="col-md-3"><div class="card text-center p-3"><h5>Critical</h5><div class="display-6 fw-bold">{{ $stats['critical'] }}</div></div></div>
</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Ref</th><th>User</th><th>Title</th><th>Priority</th><th>Status</th><th>Created</th><th></th></tr></thead>
        <tbody>
            @forelse($tickets as $ticket)
            <tr>
                <td class="font-monospace">{{ $ticket->reference_number }}</td>
                <td>{{ $ticket->user->name }}</td>
                <td>{{ $ticket->title }}</td>
                <td><span class="badge priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td>
                <td><span class="badge status-{{ $ticket->status }}">{{ $ticket->status === 'in_progress' ? 'In Progress' : ucfirst($ticket->status) }}</span></td>
                <td>{{ $ticket->created_at->format('Y-m-d') }}</td>
                <td><a href="{{ route('tickets.show', $ticket->ticket_id) }}" class="btn btn-sm btn-outline-primary rounded-pill">Review</a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-5">No tickets for your department.</td></tr>
            @endforelse
        </tbody>
    </table>
</div><div class="p-3">{{ $tickets->links() }}</div></div></div>
<style>
    .priority-critical { background-color: #ef476f; color: white; }
    .priority-high { background-color: #ffb703; color: black; }
    .priority-medium { background-color: #4895ef; color: white; }
    .priority-low { background-color: #6c757d; color: white; }
    .status-open { background-color: #ffb703; color: black; }
    .status-in_progress { background-color: #4361ee; color: white; }
    .status-resolved { background-color: #06d6a0; color: black; }
    .status-closed { background-color: #adb5bd; color: white; }
    .status-cancelled { background-color: #6c757d; color: white; }
</style>
@endsection
