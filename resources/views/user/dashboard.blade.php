@extends('layouts.app')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">My Tickets</h2>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg me-1"></i>New Report</a>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3 col-6"><div class="stat-card"><div class="text-secondary">Total</div><div class="stat-number">{{ $tickets->total() }}</div></div></div>
    <div class="col-md-3 col-6"><div class="stat-card"><div class="text-secondary">Open</div><div class="stat-number">{{ $tickets->whereIn('status',['open','in_progress'])->count() }}</div></div></div>
    <div class="col-md-3 col-6"><div class="stat-card"><div class="text-secondary">Resolved</div><div class="stat-number">{{ $tickets->where('status','resolved')->count() }}</div></div></div>
    <div class="col-md-3 col-6"><div class="stat-card"><div class="text-secondary">Critical</div><div class="stat-number">{{ $tickets->where('priority','critical')->where('status','!=','resolved')->count() }}</div></div></div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Ref</th><th>Title</th><th>Department</th><th>Priority</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                        <td class="font-monospace">{{ $ticket->reference_number }}</td>
                        <td>{{ $ticket->title }}</td>
                        <td>{{ $ticket->department->name ?? '-' }}</td>
                        <td><span class="badge priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td><span class="badge status-{{ $ticket->status }}">{{ $ticket->status === 'in_progress' ? 'In Progress' : ucfirst($ticket->status) }}</span></td>
                        <td>{{ $ticket->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket->ticket_id) }}" class="btn btn-sm btn-outline-primary rounded-pill">View</a>
                            @if($ticket->canBeCancelled())
                            <form method="POST" action="{{ route('tickets.cancel', $ticket->ticket_id) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Cancel?')">Cancel</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5">No tickets yet. <a href="{{ route('tickets.create') }}">Create one</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">{{ $tickets->links() }}</div>
    </div>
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
