<?php

namespace App\Services;

use App\Models\Data;
use App\Models\InvitationVisit;
use App\Models\KelolaUndangan\Tamu;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class InvitationAnalyticsService
{
    /**
     * Catat kunjungan halaman undangan.
     * Aman dipanggil pada setiap visit — error tidak boleh menggagalkan render undangan.
     */
    public function record(Data $data, ?Tamu $tamu, Request $request): void
    {
        try {
            // Jangan catat kunjungan milik pemilik undangan sendiri.
            if (auth()->check() && (int) auth()->id() === (int) $data->user_id) {
                return;
            }

            $ip = (string) $request->ip();
            $ua = (string) ($request->userAgent() ?? '');

            // Rate limit per IP per undangan
            $rateKey = 'visit-rate:' . $data->id . ':' . $ip;
            if (RateLimiter::tooManyAttempts($rateKey, 60)) {
                return;
            }

            $visitorHash = sha1($ip . '|' . $ua);

            // Deduplikasi: satu pengunjung dihitung maksimal sekali per 30 detik
            if (! Cache::add('visit-debounce:' . $data->id . ':' . $visitorHash, 1, now()->addSeconds(30))) {
                return;
            }

            RateLimiter::hit($rateKey, 60);

            [$referrer, $source] = $this->detectReferrer($request->headers->get('referer'));
            $device = $this->detectDevice($ua);
            $visitDate = now()->toDateString();

            $attributes = [
                'data_id' => $data->id,
                'visitor_hash' => $visitorHash,
                'visit_date' => $visitDate,
            ];

            $existing = InvitationVisit::where($attributes)->first();

            if ($existing) {
                $existing->views = $existing->views + 1;

                if ($tamu && ! $existing->tamu_id) {
                    $existing->tamu_id = $tamu->id;
                    $existing->kode = $tamu->kode;
                }

                if ($referrer && $existing->referrer_source === 'direct' && $source !== 'direct') {
                    $existing->referrer = $referrer;
                    $existing->referrer_source = $source;
                }

                $existing->save();

                return;
            }

            try {
                InvitationVisit::create($attributes + [
                    'tamu_id' => $tamu?->id,
                    'kode' => $tamu?->kode,
                    'views' => 1,
                    'referrer' => $referrer,
                    'referrer_source' => $source,
                    'device' => $device,
                ]);
            } catch (QueryException $e) {
                // Race condition: baris sudah dibuat request lain → tambah views
                InvitationVisit::where($attributes)->increment('views');
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function detectReferrer(?string $referer): array
    {
        $referer = trim((string) $referer);

        if ($referer === '') {
            return [null, 'direct'];
        }

        $host = strtolower((string) (parse_url($referer, PHP_URL_HOST) ?: ''));

        if ($host === '') {
            return [mb_substr($referer, 0, 500), 'other'];
        }

        $appHost = strtolower((string) (parse_url((string) config('app.url'), PHP_URL_HOST) ?: ''));
        if ($appHost !== '' && $host === $appHost) {
            return [null, 'direct'];
        }

        $source = match (true) {
            str_contains($host, 'whatsapp') || $host === 'wa.me' || str_ends_with($host, '.wa.me') => 'whatsapp',
            str_contains($host, 'instagram') => 'instagram',
            str_contains($host, 'facebook') || str_ends_with($host, '.fb.com') || str_contains($host, 'fb.') => 'facebook',
            str_contains($host, 'google') => 'google',
            str_contains($host, 'tiktok') => 'tiktok',
            str_contains($host, 'telegram') || $host === 't.me' => 'telegram',
            str_contains($host, 'twitter') || $host === 'x.com' || str_ends_with($host, '.x.com') => 'twitter',
            str_contains($host, 'line.') || $host === 'line.me' => 'line',
            str_contains($host, 'youtube') => 'youtube',
            default => 'other',
        };

        return [mb_substr($referer, 0, 500), $source];
    }

    public function detectDevice(?string $userAgent): string
    {
        $ua = strtolower((string) $userAgent);

        if ($ua === '') {
            return 'desktop';
        }

        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
            return 'tablet';
        }

        if (preg_match('/mobile|android|iphone|ipod|windows phone|opera mini/', $ua)) {
            return 'mobile';
        }

        return 'desktop';
    }

    public function summary(Data $data, int $days = 30): array
    {
        $base = InvitationVisit::query()->where('data_id', $data->id);

        $totalViews = (int) (clone $base)->sum('views');
        $uniqueVisitors = (clone $base)->distinct()->count('visitor_hash');
        $guestsOpened = (clone $base)->whereNotNull('tamu_id')->distinct()->count('tamu_id');

        $startDate = now()->subDays($days - 1)->toDateString();
        $periodViews = (int) (clone $base)->where('visit_date', '>=', $startDate)->sum('views');
        $periodVisitors = (clone $base)->where('visit_date', '>=', $startDate)->distinct()->count('visitor_hash');
        $todayViews = (int) (clone $base)->where('visit_date', now()->toDateString())->sum('views');

        $totalTamu = $data->tamu()->count();
        $rsvpResponded = (int) $data->ucapan()
            ->whereNotNull('tamu_id')
            ->distinct()
            ->count('tamu_id');
        $conversion = $totalTamu > 0 ? round(($rsvpResponded / $totalTamu) * 100, 1) : 0.0;

        return [
            'total_views' => $totalViews,
            'unique_visitors' => $uniqueVisitors,
            'guests_opened' => $guestsOpened,
            'total_tamu' => $totalTamu,
            'rsvp_responded' => $rsvpResponded,
            'conversion' => $conversion,
            'period_views' => $periodViews,
            'period_visitors' => $periodVisitors,
            'today_views' => $todayViews,
        ];
    }

    public function dailySeries(Data $data, int $days = 30): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = InvitationVisit::query()
            ->where('data_id', $data->id)
            ->where('visit_date', '>=', $start->toDateString())
            ->selectRaw('visit_date, SUM(views) as total_views, COUNT(DISTINCT visitor_hash) as unique_visitors')
            ->groupBy('visit_date')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->visit_date)->toDateString());

        $series = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->toDateString();
            $row = $rows->get($key);

            $series[] = [
                'date' => $key,
                'label' => $date->translatedFormat('d M'),
                'full_label' => $date->translatedFormat('l, d F Y'),
                'views' => (int) ($row->total_views ?? 0),
                'visitors' => (int) ($row->unique_visitors ?? 0),
            ];
        }

        return $series;
    }

    public function referrerBreakdown(Data $data, int $days = 30): array
    {
        $startDate = now()->subDays($days - 1)->toDateString();

        $rows = InvitationVisit::query()
            ->where('data_id', $data->id)
            ->where('visit_date', '>=', $startDate)
            ->selectRaw('referrer_source as source, SUM(views) as total_views, COUNT(DISTINCT visitor_hash) as unique_visitors')
            ->groupBy('referrer_source')
            ->orderByDesc('total_views')
            ->get();

        $total = max(1, (int) $rows->sum('total_views'));

        return $rows->map(fn ($row) => [
            'source' => $row->source ?: 'direct',
            'label' => ucfirst($row->source ?: 'direct'),
            'views' => (int) $row->total_views,
            'visitors' => (int) $row->unique_visitors,
            'percent' => round(((int) $row->total_views / $total) * 100, 1),
        ])->all();
    }

    public function deviceBreakdown(Data $data, int $days = 30): array
    {
        $startDate = now()->subDays($days - 1)->toDateString();

        $rows = InvitationVisit::query()
            ->where('data_id', $data->id)
            ->where('visit_date', '>=', $startDate)
            ->selectRaw('device, SUM(views) as total_views')
            ->groupBy('device')
            ->orderByDesc('total_views')
            ->get();

        $total = max(1, (int) $rows->sum('total_views'));

        return $rows->map(fn ($row) => [
            'device' => $row->device ?: 'desktop',
            'label' => ucfirst($row->device ?: 'desktop'),
            'views' => (int) $row->total_views,
            'percent' => round(((int) $row->total_views / $total) * 100, 1),
        ])->all();
    }

    public function topContributors(Data $data, int $limit = 10): array
    {
        $rows = InvitationVisit::query()
            ->where('data_id', $data->id)
            ->whereNotNull('tamu_id')
            ->selectRaw('tamu_id, SUM(views) as total_views, COUNT(*) as active_days, MAX(visit_date) as last_visit')
            ->groupBy('tamu_id')
            ->orderByDesc('total_views')
            ->limit($limit)
            ->get();

        if ($rows->isEmpty()) {
            return [];
        }

        $tamus = Tamu::with('ucapan')
            ->whereIn('id', $rows->pluck('tamu_id'))
            ->get()
            ->keyBy('id');

        return $rows->map(function ($row) use ($tamus) {
            $tamu = $tamus->get($row->tamu_id);
            $status = strtolower((string) ($tamu?->ucapan?->status ?? ''));

            $rsvp = 'Belum Respon';
            if ($status !== '') {
                if (in_array($status, ['hadir', 'yes'], true)) {
                    $rsvp = 'Hadir';
                } elseif (in_array($status, ['ragu', 'maybe', 'akan hadir'], true)) {
                    $rsvp = 'Ragu';
                } else {
                    $rsvp = 'Berhalangan';
                }
            }

            return [
                'tamu_id' => $row->tamu_id,
                'nama' => $tamu?->nama ?? 'Tamu',
                'kode' => $tamu?->kode,
                'views' => (int) $row->total_views,
                'active_days' => (int) $row->active_days,
                'last_visit' => $row->last_visit,
                'rsvp' => $rsvp,
            ];
        })->all();
    }
}
