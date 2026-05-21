<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TicketUpdatedNotification extends Notification
{
    use Queueable;

    protected $ticket;
    protected $message;

    public function __construct(Ticket $ticket, $message)
    {
        $this->ticket = $ticket;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Update on Ticket ' . $this->ticket->reference_number)
            ->line('A new response has been added.')
            ->line('Message: ' . substr($this->message, 0, 100))
            ->action('View Ticket', route('tickets.show', $this->ticket->ticket_id));
    }

    public function toDatabase($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->ticket_id,
            'reference' => $this->ticket->reference_number,
            'message' => 'New response: ' . substr($this->message, 0, 80),
        ];
    }
}
