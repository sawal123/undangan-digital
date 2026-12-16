<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RsvpReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly string $invitationTitle,
        private readonly int $totalGuests,
        private readonly int $responded,
        private readonly int $pending,
        private readonly string $eventDateText,
        private readonly string $dashboardUrl,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reminder RSVP — ' . $this->invitationTitle)
            ->greeting('Reminder RSVP')
            ->line("Acara {$this->invitationTitle} akan segera berlangsung ({$this->eventDateText}).")
            ->line("Konfirmasi kehadiran masuk: {$this->responded} dari {$this->totalGuests} tamu undangan.")
            ->line("Masih ada {$this->pending} tamu yang belum memberikan konfirmasi kehadiran.")
            ->action('Buka Dashboard Tamu & RSVP', $this->dashboardUrl)
            ->line('Silakan ingatkan tamu yang belum mengonfirmasi melalui halaman Tamu & RSVP.');
    }
}
