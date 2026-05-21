@extends('layouts.app')
@section('content')
<div class="row"><div class="col-lg-8 mx-auto">
    <div class="card mb-4"><div class="card-header bg-white"><h4 class="mb-0">{{ $ticket->title }}</h4><span class="text-muted">Ref: {{ $ticket->reference_number }}</span></div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6"><strong>Submitted by:</strong> {{ $ticket->user->name }}</div>
            <div class="col-md-6"><strong>Date:</strong> {{ $ticket->created_at->format('F j, Y, g:i a') }}</div>
            <div class="col-md-6"><strong>Department:</strong> {{ $ticket->department->name ?? 'N/A' }}</div>
        </div>
        <div class="mt-3"><strong>Description:</strong><div class="bg-light p-3 rounded mt-1">{{ nl2br(e($ticket->description)) }}</div></div>
        @if($ticket->attachments->count())<div class="mt-3"><strong>Attachments:</strong><ul>@foreach($ticket->attachments as $file)<li><a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">{{ $file->original_name }}</a></li>@endforeach</ul></div>@endif
    </div></div>

    <!-- Conversation -->
    <div class="card mb-4"><div class="card-header bg-white"><h5 class="mb-0">Conversation</h5></div><div class="card-body p-0"><div class="list-group list-group-flush">
        @foreach($ticket->responses->where('is_internal', false) as $resp)
        <div class="list-group-item">
            <div class="d-flex justify-content-between">
                <strong>
                    {{ $resp->user->name }}
                    @if($resp->user->isSystemAdmin() || $resp->user->isDeptAdmin())
                        <span class="badge bg-primary">Admin</span>
                    @endif
                </strong>
                <small>{{ $resp->created_at->diffForHumans() }}</small>
            </div>
            <div>{{ nl2br(e($resp->message)) }}</div>
        </div>
        @endforeach
        @if($ticket->responses->where('is_internal', false)->isEmpty())<div class="list-group-item text-center text-muted">No responses yet.</div>@endif
    </div></div></div>

    @if(auth()->user()->isSystemAdmin() || auth()->user()->isDeptAdmin())
        @if($ticket->responses->where('is_internal', true)->count())
        <div class="card border-warning mb-4"><div class="card-header bg-warning bg-opacity-10"><h5 class="mb-0">Internal Notes</h5></div><div class="card-body p-0"><div class="list-group list-group-flush">
            @foreach($ticket->responses->where('is_internal', true) as $note)
            <div class="list-group-item bg-light"><div class="d-flex justify-content-between"><strong>{{ $note->user->name }}</strong><small>{{ $note->created_at->format('M d, H:i') }}</small></div><div>{{ nl2br(e($note->message)) }}</div></div>
            @endforeach
        </div></div></div>
        @endif
    @endif

    <div class="card mb-4"><div class="card-header bg-white"><h5 class="mb-0">Add Response</h5></div><div class="card-body">
        <form method="POST" action="{{ route('tickets.response', $ticket->ticket_id) }}">
            @csrf
            <textarea name="message" rows="4" class="form-control mb-3" placeholder="Type your message..." required></textarea>
            @if(auth()->user()->isSystemAdmin() || auth()->user()->isDeptAdmin())
            <div class="form-check mb-3"><input type="checkbox" name="is_internal" class="form-check-input" id="internalNote"><label class="form-check-label text-muted" for="internalNote"><i class="bi bi-incognito"></i> Internal note (only visible to admins)</label></div>
            @endif
            <button type="submit" class="btn btn-primary rounded-pill px-4">Send Response</button>
        </form>
    </div></div>

    @if(auth()->user()->isSystemAdmin() || auth()->user()->isDeptAdmin())
    <div class="card mb-4"><div class="card-header bg-white"><h5 class="mb-0">Administrative Actions</h5></div><div class="card-body">
        <form method="POST" action="{{ route(auth()->user()->isSystemAdmin() ? 'system.tickets.status' : 'dept.tickets.status', $ticket->ticket_id) }}" class="row g-3">
            @csrf
            <div class="col-auto"><select name="status" class="form-select">
                <option value="open" {{ $ticket->status=='open'?'selected':'' }}>Open</option>
                <option value="in_progress" {{ $ticket->status=='in_progress'?'selected':'' }}>In Progress</option>
                <option value="resolved" {{ $ticket->status=='resolved'?'selected':'' }}>Resolved</option>
                <option value="closed" {{ $ticket->status=='closed'?'selected':'' }}>Closed</option>
                @if(auth()->user()->isSystemAdmin())<option value="cancelled" {{ $ticket->status=='cancelled'?'selected':'' }}>Cancelled</option>@endif
            </select></div>
            <div class="col-auto"><button type="submit" class="btn btn-warning">Update Status</button></div>
        </form>
    </div></div>
    @endif

    @if(!auth()->user()->isSystemAdmin() && !auth()->user()->isDeptAdmin() && $ticket->canBeCancelled())
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('tickets.cancel', $ticket->ticket_id) }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger rounded-pill" onclick="return confirm('Cancel this ticket?')">Cancel Ticket</button>
        </form>
    </div></div>
    @endif

    @if(auth()->id() === $ticket->user_id && $ticket->status === 'resolved' && is_null($ticket->rating))
    <div class="card"><div class="card-header bg-white"><h5 class="mb-0">Rate this resolution</h5></div><div class="card-body">
        <form method="POST" action="{{ route('tickets.rate', $ticket->ticket_id) }}">
            @csrf
            <select name="rating" class="form-select w-auto d-inline-block" required><option value="">Select rating</option>@for($i=1;$i<=5;$i++)<option value="{{ $i }}">{{ $i }} star{{ $i!=1?'s':'' }}</option>@endfor</select>
            <button type="submit" class="btn btn-success">Submit Rating</button>
        </form>
    </div></div>
    @elseif($ticket->rating && auth()->id() === $ticket->user_id)
    <div class="alert alert-success">Thank you for your rating ({{ $ticket->rating }}/5).</div>
    @endif
</div></div>
@endsection
