<?php

namespace App\Console\Commands;

use App\Models\Data;
use App\Notifications\RsvpReminderNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendRsvpReminders extends Command
{
    protected $signature = 'rsvp:send-reminders {--days=3 : Kirim reminder untuk acara dalam N hari ke depan}';

    protected $description = 'Kirim reminder RSVP ke pemilik undangan untuk tamu yang belum konfirmasi kehadiran.';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $startDate = now()->startOfDay()->toDateString();
        $endDate = now()->addDays($days)->endOfDay()->toDateString();

        $invitations = Data::query()
            ->with(['user', 'acara'])
            ->where('isActive', true)
            ->whereHas('acara', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            })
            ->whereHas('FiturUcapan', function ($query) {
                $query->where('isActive', true);
            })
            ->get();

        $sent = 0;
        $skipped = 0;

        foreach ($invitations as $data) {
            if (! $data->user || ! $data->user->email) {
                continue;
            }

            $cacheKey = 'rsvp_reminder:' . $data->id . ':' . now()->toDateString();
            if (! Cache::add($cacheKey, 1, now()->endOfDay())) {
                $skipped++;

                continue;
            }

            $totalGuests = $data->tamu()->count();
            $responded = (int) $data->ucapan()->whereNotNull('tamu_id')->distinct()->count('tamu_id');
            $pending = max(0, $totalGuests - $responded);

            if ($pending <= 0) {
                $skipped++;

                continue;
            }

            $nextEvent = $data->acara->sortBy('date')->first();
            $eventDateText = 'segera';

            if ($nextEvent?->date) {
                try {
                    $eventDateText = \Carbon\Carbon::parse($nextEvent->date)->translatedFormat('d F Y');
                } catch (\Throwable $e) {
                    $eventDateText = (string) $nextEvent->date;
                }
            }

            $data->user->notify(new RsvpReminderNotification(
                invitationTitle: $data->title ?: ($data->slug ?: 'Undangan'),
                totalGuests: $totalGuests,
                responded: $responded,
                pending: $pending,
                eventDateText: $eventDateText,
                dashboardUrl: route('dashboard.undangan.tamu', ['id' => $data->uid, 'tab' => 'rsvp']),
            ));

            $sent++;
        }

        $this->info("RSVP reminders queued: {$sent}, skipped: {$skipped}.");

        return self::SUCCESS;
    }
}
