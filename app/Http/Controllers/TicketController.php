<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketResponse;
use App\Models\User;
use App\Models\Department;
use App\Notifications\TicketCreatedNotification;
use App\Notifications\TicketUpdatedNotification;
use App\Notifications\TicketStatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        if ($user->isSystemAdmin()) return redirect()->route('system.dashboard');
        if ($user->isDeptAdmin())   return redirect()->route('dept.dashboard');
        return redirect()->route('user.dashboard');
    }

    // -------------------- USER --------------------
    public function userDashboard()
    {
        $tickets = Auth::user()->tickets()->orderBy('created_at', 'desc')->paginate(10);
        return view('user.dashboard', compact('tickets'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('user.create_ticket', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,department_id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'attachments.*' => 'nullable|file|max:5120',
        ]);

        $user = Auth::user();

        $ticket = Ticket::create([
            'reference_number' => '',
            'user_id' => $user->id,
            'department_id' => $request->department_id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'open',
        ]);

        // Attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('ticket_attachments', 'public');
                $ticket->attachments()->create([
                    'user_id' => $user->id,
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]);
            }
        }

        // Notify department admins of chosen department + system admins
        $deptAdmins = User::where('role', 'dept_admin')
                         ->where('department_id', $request->department_id)
                         ->get();
        $systemAdmins = User::where('role', 'system_admin')->get();
        $recipients = $deptAdmins->merge($systemAdmins)->unique('id');
        Notification::send($recipients, new TicketCreatedNotification($ticket));

        $user->notify(new TicketCreatedNotification($ticket));

        return redirect()->route('tickets.show', $ticket->ticket_id)
                         ->with('success', 'Ticket submitted. Reference: ' . $ticket->reference_number);
    }

    public function show(Ticket $ticket)
    {
        $user = Auth::user();
        if ($user->isSystemAdmin()) {
            // allowed
        } elseif ($user->isDeptAdmin()) {
            if ($ticket->department_id != $user->department_id) abort(403);
        } else {
            if ($ticket->user_id != $user->id) abort(403);
        }
        $ticket->load(['responses.user', 'attachments']);
        return view('tickets.show', compact('ticket'));
    }

    public function addResponse(Request $request, Ticket $ticket)
    {
        $user = Auth::user();
        if (!$user->isSystemAdmin() && !$user->isDeptAdmin() && $ticket->user_id != $user->id) abort(403);
        if ($user->isDeptAdmin() && $ticket->department_id != $user->department_id) abort(403);

        $request->validate(['message' => 'required|string']);
        $isInternal = ($user->isSystemAdmin() || $user->isDeptAdmin()) ? $request->boolean('is_internal') : false;

        $ticket->responses()->create([
            'user_id' => $user->id,
            'message' => $request->message,
            'is_internal' => $isInternal,
        ]);

        if (($user->isSystemAdmin() || $user->isDeptAdmin()) && $ticket->status === 'open') {
            $ticket->status = 'in_progress';
            $ticket->save();
        }

        if ($user->isSystemAdmin() || $user->isDeptAdmin()) {
            $ticket->user->notify(new TicketUpdatedNotification($ticket, $request->message));
        } else {
            $deptAdmins = User::where('role','dept_admin')->where('department_id',$ticket->department_id)->get();
            $systemAdmins = User::where('role','system_admin')->get();
            $recipients = $deptAdmins->merge($systemAdmins)->unique('id');
            Notification::send($recipients, new TicketUpdatedNotification($ticket, $request->message));
        }

        return back()->with('success', 'Response added.');
    }

    public function cancel(Ticket $ticket)
    {
        $user = Auth::user();
        if ($ticket->user_id != $user->id) abort(403);
        if (!$ticket->canBeCancelled()) {
            return back()->with('error', 'This ticket cannot be cancelled.');
        }
        $ticket->cancel();
        $admins = User::where('role', 'system_admin')->get();
        $deptAdmins = User::where('role','dept_admin')->where('department_id',$ticket->department_id)->get();
        $recipients = $deptAdmins->merge($admins)->unique('id');
        Notification::send($recipients, new TicketStatusChangedNotification($ticket, $ticket->status, 'cancelled'));
        return back()->with('success', 'Ticket cancelled.');
    }

    public function rate(Request $request, Ticket $ticket)
    {
        if (Auth::user()->id !== $ticket->user_id) abort(403);
        $request->validate(['rating' => 'required|integer|min:1|max:5']);
        $ticket->rating = $request->rating;
        $ticket->save();
        return back()->with('success', 'Thank you for your rating.');
    }

    // -------------------- DEPT ADMIN --------------------
    public function deptDashboard()
    {
        $deptId = Auth::user()->department_id;
        $tickets = Ticket::where('department_id', $deptId)->with('user')->orderBy('created_at', 'desc')->paginate(15);
        $stats = [
            'total'    => $tickets->total(),
            'open'     => Ticket::where('department_id', $deptId)->whereIn('status', ['open','in_progress'])->count(),
            'resolved' => Ticket::where('department_id', $deptId)->where('status', 'resolved')->count(),
            'critical' => Ticket::where('department_id', $deptId)->where('priority','critical')->where('status','!=','resolved')->count(),
        ];
        return view('dept.dashboard', compact('tickets', 'stats'));
    }

    public function deptUpdateStatus(Request $request, Ticket $ticket)
    {
        $user = Auth::user();
        if (!$user->isDeptAdmin() || $ticket->department_id != $user->department_id) abort(403);
        $request->validate(['status' => 'required|in:open,in_progress,resolved,closed']);
        $old = $ticket->status;
        $ticket->status = $request->status;
        if ($request->status === 'resolved' && !$ticket->resolved_at) $ticket->resolved_at = now();
        $ticket->save();

        $ticket->responses()->create([
            'user_id'  => $user->id,
            'message'  => "Status changed from {$old} to {$request->status}.",
            'is_internal' => true,
        ]);

        $ticket->user->notify(new TicketStatusChangedNotification($ticket, $old, $request->status));
        return back()->with('success', 'Status updated.');
    }

    // -------------------- SYSTEM ADMIN --------------------
    public function systemDashboard(Request $request)
    {
        $query = Ticket::with('user','department');
        if ($request->filled('department_id')) $query->where('department_id', $request->department_id);
        if ($request->filled('status'))        $query->where('status', $request->status);
        if ($request->filled('priority'))      $query->where('priority', $request->priority);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")->orWhere('title', 'like', "%{$search}%");
            });
        }
        $tickets = $query->orderBy('created_at','desc')->paginate(15);
        $stats = [
            'total'    => Ticket::count(),
            'open'     => Ticket::whereIn('status',['open','in_progress'])->count(),
            'resolved' => Ticket::where('status','resolved')->count(),
            'critical' => Ticket::where('priority','critical')->where('status','!=','resolved')->count(),
        ];
        $departments = Department::all();
        return view('system.dashboard', compact('tickets','stats','departments'));
    }

    public function systemUpdateStatus(Request $request, Ticket $ticket)
    {
        if (!Auth::user()->isSystemAdmin()) abort(403);
        $request->validate(['status' => 'required|in:open,in_progress,resolved,closed,cancelled']);
        $old = $ticket->status;
        $ticket->status = $request->status;
        if ($request->status === 'resolved' && !$ticket->resolved_at) $ticket->resolved_at = now();
        $ticket->save();
        $ticket->responses()->create([
            'user_id'  => Auth::id(),
            'message'  => "System Admin changed status from {$old} to {$request->status}.",
            'is_internal' => true,
        ]);
        $ticket->user->notify(new TicketStatusChangedNotification($ticket, $old, $request->status));
        return back()->with('success', 'Status updated.');
    }
}
