<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $primaryKey = 'ticket_id';
    protected $fillable = [
        'reference_number', 'user_id', 'department_id', 'title',
        'description', 'priority', 'status', 'resolved_at', 'rating',
    ];

    protected $casts = ['resolved_at' => 'datetime'];

    protected static function booted()
    {
        static::creating(function ($ticket) {
            if (empty($ticket->reference_number)) {
                $last = static::latest('ticket_id')->first();
                $nextId = $last ? $last->ticket_id + 1 : 1;
                $ticket->reference_number = 'CIMS-' . date('Ymd') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    public function responses()
    {
        return $this->hasMany(TicketResponse::class, 'ticket_id', 'ticket_id');
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class, 'ticket_id', 'ticket_id');
    }

    public function canBeCancelled()
    {
        return in_array($this->status, ['open', 'in_progress']);
    }

    public function cancel()
    {
        $this->status = 'cancelled';
        $this->save();
    }
}
