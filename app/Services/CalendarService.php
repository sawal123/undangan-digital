<?php

namespace App\Services;

use App\Models\Data;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class CalendarService
{
    /**
     * Membangun payload kalender standar dari entitas Data undangan.
     */
    public function getEventCalendarData(Data $data): array
    {
        $acara = $data->acara?->get(1) ?? $data->acara?->first();

        // Ambil nama acara berdasarkan tipe event
        if ($data->eventType?->name === 'Ulang Tahun' || $data->birthdayProfile) {
            $name = $data->birthdayProfile?->nama_panggilan ?: ($data->birthdayProfile?->nama_lengkap ?: 'Ulang Tahun');
            $title = "Ulang Tahun {$name}";
        } else {
            $couple = $data->couple_name ?: 'Pernikahan';
            $title = "The Wedding of {$couple}";
        }

        $dateStr = $acara?->date ?? now()->toDateString();
        $timeStr = $acara?->jam_start ?? ($acara?->jam_mulai ?? ($acara?->waktu ?? '09:00:00'));

        // Bersihkan string jam
        $cleanTime = preg_replace('/[^0-9:]/', '', (string) $timeStr) ?: '09:00:00';
        if (strlen($cleanTime) === 5) {
            $cleanTime .= ':00';
        }

        try {
            $start = Carbon::parse("{$dateStr} {$cleanTime}");
        } catch (\Throwable $e) {
            $start = Carbon::parse($dateStr);
        }

        $end = (clone $start)->addHours(4);

        $venue = $acara?->vanue ?? ($acara?->tempat ?? '');
        $location = trim(($venue ? $venue . ', ' : '') . ($acara?->alamat ?: ''));
        $details = "Undangan resmi: " . url('/u/' . $data->slug);

        return [
            'title' => $title,
            'start' => $start,
            'end' => $end,
            'location' => $location ?: 'Lokasi Acara',
            'details' => $details,
            'google_url' => $this->buildGoogleCalendarUrl($title, $start, $end, $details, $location),
        ];
    }

    /**
     * Menghasilkan URL langsung ke Google Calendar.
     */
    public function buildGoogleCalendarUrl(
        string $title,
        Carbon $startDate,
        Carbon $endDate,
        ?string $details = null,
        ?string $location = null
    ): string {
        $dates = $startDate->clone()->setTimezone('UTC')->format('Ymd\THis\Z') . '/' . $endDate->clone()->setTimezone('UTC')->format('Ymd\THis\Z');

        $params = [
            'action' => 'TEMPLATE',
            'text' => $title,
            'dates' => $dates,
            'details' => $details ?? '',
            'location' => $location ?? '',
        ];

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    /**
     * Menghasilkan isi file standar iCalendar (.ics).
     */
    public function buildIcsContent(
        string $title,
        Carbon $startDate,
        Carbon $endDate,
        ?string $details = null,
        ?string $location = null,
        ?string $url = null
    ): string {
        $dtStart = $startDate->clone()->setTimezone('UTC')->format('Ymd\THis\Z');
        $dtEnd = $endDate->clone()->setTimezone('UTC')->format('Ymd\THis\Z');
        $dtStamp = now()->setTimezone('UTC')->format('Ymd\THis\Z');
        $uid = Str::uuid()->toString() . '@wayaenikah.com';

        $cleanTitle = str_replace(["\r", "\n"], ' ', $title);
        $cleanLocation = str_replace(["\r", "\n"], ' ', $location ?? '');
        $cleanDetails = str_replace(["\r\n", "\r", "\n"], "\\n", $details ?? '');

        return "BEGIN:VCALENDAR\r\n" .
            "VERSION:2.0\r\n" .
            "PRODID:-//WayaeNikah//Undangan Digital//ID\r\n" .
            "CALSCALE:GREGORIAN\r\n" .
            "METHOD:PUBLISH\r\n" .
            "BEGIN:VEVENT\r\n" .
            "UID:{$uid}\r\n" .
            "DTSTAMP:{$dtStamp}\r\n" .
            "DTSTART:{$dtStart}\r\n" .
            "DTEND:{$dtEnd}\r\n" .
            "SUMMARY:{$cleanTitle}\r\n" .
            "DESCRIPTION:{$cleanDetails}\r\n" .
            "LOCATION:{$cleanLocation}\r\n" .
            ($url ? "URL:{$url}\r\n" : "") .
            "STATUS:CONFIRMED\r\n" .
            "END:VEVENT\r\n" .
            "END:VCALENDAR\r\n";
    }
}
