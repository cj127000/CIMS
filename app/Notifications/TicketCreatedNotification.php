<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TicketCreatedNotification extends Notification
{
    use Queueable;

    protected $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Incident/Complaint: ' . $this->ticket->reference_number)
            ->line('A new ticket has been submitted.')
            ->line('Title: ' . $this->ticket->title)
            ->line('Priority: ' . ucfirst($this->ticket->priority))
            ->action('View Ticket', route('tickets.show', $this->ticket->ticket_id));
    }

    public function toDatabase($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->ticket_id,
            'reference' => $this->ticket->reference_number,
            'title' => $this->ticket->title,
            'message' => 'New ticket submitted by ' . ($this->ticket->user->name ?? 'a user'),
        ];
    }
}
