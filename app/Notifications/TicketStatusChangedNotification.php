<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TicketStatusChangedNotification extends Notification
{
    use Queueable;

    protected $ticket;
    protected $oldStatus;
    protected $newStatus;

    public function __construct(Ticket $ticket, $oldStatus, $newStatus)
    {
        $this->ticket = $ticket;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Ticket Status Changed: ' . $this->ticket->reference_number)
            ->line("Status updated from **{$this->oldStatus}** to **{$this->newStatus}**.")
            ->action('View Ticket', route('tickets.show', $this->ticket->ticket_id));
    }

    public function toDatabase($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->ticket_id,
            'reference' => $this->ticket->reference_number,
            'message' => "Status changed from {$this->oldStatus} to {$this->newStatus}",
        ];
    }
}
