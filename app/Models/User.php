<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'department_id', 'is_approved',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_approved' => 'boolean',
    ];

    public function isSystemAdmin()   { return $this->role === 'system_admin'; }
    public function isDeptAdmin()     { return $this->role === 'dept_admin' && $this->is_approved; }
    public function isPendingDeptAdmin() { return $this->role === 'dept_admin' && !$this->is_approved; }
    public function isUser()          { return $this->role === 'user'; }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'user_id', 'id');
    }

    public function responses()
    {
        return $this->hasMany(TicketResponse::class, 'user_id', 'id');
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class, 'user_id', 'id');
    }
}
