<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketResponse extends Model
{
    protected $primaryKey = 'response_id';
    protected $fillable = ['ticket_id', 'user_id', 'message', 'is_internal'];

    protected $casts = ['is_internal' => 'boolean'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id', 'ticket_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
