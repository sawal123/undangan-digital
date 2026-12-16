<?php

namespace App\Http\Controllers;

use App\Models\Data;
use App\Models\KelolaUndangan\FiturUcapan;
use App\Models\KelolaUndangan\Tamu;
use App\Models\KelolaUndangan\Ucapan;
use App\Services\CalendarService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TemaController extends Controller
{
    protected function getData($id)
    {
        return Crypt::decryptString($id);
    }

    public function index($slug)
    {
        return Data::where('slug', $slug)->first();
    }

    public function demo($token)
    {
        try {
            $payload = json_decode(Crypt::decryptString($token), true);

            if (! is_array($payload) || ! isset($payload['path'], $payload['data_id'], $payload['user_id'])) {
                return abort(404, 'Tema atau data tidak ditemukan.');
            }

            // Token dibuat khusus untuk pemilik data; tolak jika diakses user lain.
            if (! auth()->check() || (int) $payload['user_id'] !== (int) auth()->id()) {
                return abort(403, 'Anda tidak memiliki akses untuk melihat preview ini.');
            }

            $data = Data::with([
                'pria',
                'wanita',
                'birthdayProfile',
                'eventDetail',
                'acara',
                'galery',
                'sound',
                'FiturUcapan',
                'streaming',
                'kado.giftPay',
                'fiturKado',
                'imageKisah',
                'kisah.image',
                'dataFont.titleFont',
                'dataFont.subFont',
                'thumbnailWas',
                'teksUndangan',
                'coverUndangan',
                'setting',
                'qoute',
                'teksPenutup',
                'ucapan.tamu',
                'rundowns.acara',
            ])
                ->where('id', $payload['data_id'])
                ->where('user_id', auth()->id())
                ->firstOrFail();

            $preparedData = $this->prepareInvitationData($data, 'Nama Tamu (Contoh)');

            return view($payload['path'], $preparedData);
        } catch (\Exception $e) {
            \Log::error('Error saat demo tema: ' . $e->getMessage());

            return abort(404, 'Tema atau data tidak ditemukan.');
        }
    }

    public function temademo($demo)
    {
        // Data tema lama hanya menyimpan slug (contoh: "quinceanera"),
        // sedangkan tema baru menyimpan nama view lengkap ("temademo.quinceanera").
        $view = str_starts_with($demo, 'temademo.')
            ? $demo
            : 'temademo.' . $demo;

        if (! View::exists($view)) {
            abort(404, 'Tema demo tidak ditemukan.');
        }

        return view($view);
    }

    public function visit($slug, $tamu = null)
    {
        try {
            $data = Data::with([
                'theme',
                'eventType',
                'pria',
                'wanita',
                'birthdayProfile',
                'eventDetail',
                'acara',
                'galery',
                'sound',
                'FiturUcapan',
                'streaming',
                'kado.giftPay',
                'fiturKado',
                'imageKisah',
                'kisah.image',
                'dataFont.titleFont',
                'dataFont.subFont',
                'thumbnailWas',
                'teksUndangan',
                'coverUndangan',
                'setting',
                'qoute',
                'teksPenutup',
                'ucapan.tamu',
                'rundowns.acara',
            ])->where('slug', $slug)->firstOrFail();

            if (! $data->canBeShared()) {
                return abort(403, 'Undangan belum aktif dan belum bisa dibagikan. Silakan upgrade ke premium untuk membagikan undangan ke tamu.');
            }

            // Validasi theme
            if (is_null($data->theme_id) || ! $data->theme) {
                session()->flash('message', 'Harap Pilih Tema Terlebih Dahulu!');

                return redirect()->back();
            }

            $preparedData = $this->prepareInvitationData($data, $tamu);

            $tamuModel = $tamu ? $data->tamu()->where('kode', $tamu)->first() : null;
            app(\App\Services\InvitationAnalyticsService::class)->record($data, $tamuModel, request());

            return view($data->theme->path, $preparedData);
        } catch (ModelNotFoundException $e) {
            return abort(404, 'Undangan tidak ditemukan.');
        } catch (\Exception $e) {
            \Log::error('Error saat visit undangan: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan, silakan coba lagi.');

            return redirect()->back();
        }
    }

    protected function prepareInvitationData($data, $tamu = null)
    {
        // Pengambilan koleksi acara yang lebih handal
        $acara = $data->acara?->get(1) ?? $data->acara?->first();

        $thumbnailWa = $data->thumbnailWas;

        // Mencari tamu
        $ta = $tamu ? $data->tamu()->where('kode', $tamu)->first() : null;

        $hari = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        $bulan = [
            'Jan' => 'Januari',
            'Feb' => 'Februari',
            'Mar' => 'Maret',
            'Apr' => 'April',
            'May' => 'Mei',
            'Jun' => 'Juni',
            'Jul' => 'Juli',
            'Aug' => 'Agustus',
            'Sep' => 'September',
            'Oct' => 'Oktober',
            'Nov' => 'November',
            'Dec' => 'Desember',
        ];

        $video = $data->galery->pluck('video')->filter()->values()->toArray();
        $poto = $data->galery->pluck('poto')->filter()->values()->toArray();

        $calData = app(CalendarService::class)->getEventCalendarData($data);

        $guestKode = $ta?->kode ?: $tamu;
        $guestCheckInUrl = $guestKode
            ? url('/u/' . $data->slug . '/checkin/' . $guestKode)
            : null;

        return [
            'data' => $data,
            'coupleNames' => $data->couple_name,
            'coupleFullNames' => $data->couple_full_name,
            'isWanitaFirst' => $data->is_wanita_first,
            'firstPerson' => $data->first_person,
            'secondPerson' => $data->second_person,
            'hari' => $hari,
            'bulan' => $bulan,
            'tamu' => $ta?->nama ?? $tamu ?? 'Tamu Undangan',
            'video' => $video,
            'poto' => $poto,
            'kode' => $tamu,
            'tamuModel' => $ta,
            'sesi' => $ta?->sesi,
            'guestCheckInUrl' => $guestCheckInUrl,
            'guestQrUrl' => $guestCheckInUrl
                ? "https://api.qrserver.com/v1/create-qr-code/?size=250x250&format=svg&data=" . urlencode($guestCheckInUrl)
                : null,
            'googleCalUrl' => $calData['google_url'],
            'calendarData' => $calData,
            'icsDownloadUrl' => route('download.ics', $data->slug),
            'ucapan' => $data->ucapan()
                ->with(['tamu', 'acara'])
                ->where('is_approved', true)
                ->orderByDesc('is_pinned')
                ->latest('id')
                ->get(),
            'acara' => $acara,
            'thumbnailWa' => $thumbnailWa,
            'rundowns' => $data->rundowns ? $data->rundowns->where('is_active', true)->values() : collect(),
            'errors' => session('errors', new \Illuminate\Support\ViewErrorBag()),
        ];
    }

    public function saveDoa(Request $request)
    {
        $va = $request->validate([
            'dataId' => 'required|exists:data,id',
            'nama' => 'nullable|string|max:50',
            'ucapan' => 'required|string|max:255',
            'status' => ['required', Rule::in(['hadir', 'tidak_hadir', 'tidak_datang', 'Hadir', 'Tidak Hadir', 'ragu', 'Datang Dong'])],
            'jumlah_hadir' => 'nullable|integer|min:1|max:20',
            'acara_id' => [
                'nullable',
                'integer',
                Rule::exists('acaras', 'id')->where(fn ($query) => $query->where('data_id', (int) $request->input('dataId'))),
            ],
            'kode' => 'nullable|string|max:255',
        ], [
            'ucapan.required' => 'Ucapan tidak boleh kosong.',
            'ucapan.max' => 'Ucapan tidak boleh lebih dari 255 karakter.',
            'status.required' => 'Pilih Kehadiran Kamu.',
            'acara_id.exists' => 'Acara yang dipilih tidak valid.',
        ]);
        $va['status'] = $this->normalizeAttendanceStatus($va['status']);

        if ($this->isSpamUcapan((string) $va['ucapan'])) {
            return $this->saveDoaError($request, 'Ucapan terdeteksi sebagai spam. Mohon tulis pesan yang sopan tanpa tautan.', 422);
        }

        $data = Data::findOrFail($va['dataId']);

        if (! $data->canBeShared()) {
            return $this->saveDoaError($request, 'Undangan belum aktif.', 403);
        }

        $fitur = FiturUcapan::where('data_id', $data->id)->first();

        if (! $fitur || ! $fitur->isActive) {
            return $this->saveDoaError($request, 'Fitur ucapan tidak tersedia.', 403);
        }

        $isPublicActive = $fitur?->publicIsActive ?? true;

        // Cek tamu dengan scope spesifik ke data_id undangan agar aman
        $tamu = Tamu::where('data_id', $data->id)
            ->where('kode', $va['kode'] ?? null)
            ->first();

        // Rate-limit per tamu (atau per IP untuk pengunjung publik)
        $rateKey = 'ucapan:' . $data->id . ':' . ($tamu?->id ? 'tamu:' . $tamu->id : 'ip:' . $request->ip());
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);

            return $this->saveDoaError($request, "Terlalu banyak mengirim ucapan. Coba lagi dalam {$seconds} detik.", 429);
        }

        $addTamu = null;

        if (! $tamu && ! $isPublicActive) {
            return $this->saveDoaError($request, 'Anda Tidak Masuk Dalam Daftar Tamu Yang Diundang.', 403);
        } elseif (! $tamu && $isPublicActive) {
            if (empty($va['nama'])) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Nama tidak boleh kosong.',
                        'errors' => ['nama' => ['Nama tidak boleh kosong.']],
                    ], 422);
                }

                return redirect()->back()->withErrors([
                    'nama' => 'Nama tidak boleh kosong.',
                ])->withInput();
            }
        }

        $doa = DB::transaction(function () use ($data, $tamu, $isPublicActive, $va, &$addTamu) {
            $guestName = $tamu?->nama ?? $va['nama'] ?? null;

            $duplicate = Ucapan::where('data_id', $data->id)
                ->where('ucapan', $va['ucapan'])
                ->where('created_at', '>=', now()->subMinute())
                ->whereHas('tamu', function ($query) use ($guestName, $tamu) {
                    if ($tamu) {
                        $query->whereKey($tamu->id);

                        return;
                    }

                    $query->whereRaw('LOWER(nama) = ?', [Str::lower((string) $guestName)]);
                })
                ->exists();

            abort_if($duplicate, 429, 'Ucapan yang sama sudah dikirim.');

            if (! $tamu && $isPublicActive) {
                $attempts = 0;
                while (true) {
                    $attempts++;
                    do {
                        $kode = Str::lower(Str::random(12));
                    } while (Tamu::where('data_id', $data->id)->where('kode', $kode)->exists());

                    try {
                        $addTamu = Tamu::create([
                            'data_id' => $data->id,
                            'kode' => $kode,
                            'nama' => $va['nama'],
                            'slug' => Str::slug($va['nama']),
                        ]);
                        break;
                    } catch (\Illuminate\Database\QueryException $e) {
                        if ($attempts >= 3) {
                            throw $e;
                        }
                    }
                }
            }

            $guest = $tamu ?: $addTamu;
            $pax = $va['status'] === 'tidak_hadir' ? 0 : max(1, (int) ($va['jumlah_hadir'] ?? 1));

            return Ucapan::create([
                'data_id' => $data->id,
                'tamu_id' => $guest->id,
                'acara_id' => $va['acara_id'] ?? null,
                'ucapan' => $va['ucapan'],
                'status' => $va['status'],
                'jumlah_hadir' => $pax,
                'is_approved' => true,
            ]);
        });

        RateLimiter::hit($rateKey, 600);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Ucapan doa berhasil dikirim',
                'doa' => [
                    'nama' => $tamu ? $tamu->nama : $addTamu->nama,
                    'ucapan' => $doa->ucapan,
                    'status' => $doa->status,
                    'acara_id' => $doa->acara_id,
                    'jumlah_hadir' => $doa->jumlah_hadir,
                    'created_at' => $doa->created_at->diffForHumans(),
                ],
            ]);
        }

        return redirect()->back()->with('message', 'Ucapan doa berhasil dikirim');
    }

    protected function isSpamUcapan(string $text): bool
    {
        $text = trim($text);

        if ($text === '') {
            return false;
        }

        // Tolak tautan / promosi di dalam ucapan
        if (preg_match('#(https?://|www\.|\.(com|id|net|org|xyz|link|shop)\b)#i', $text)) {
            return true;
        }

        // Tolak karakter yang diulang berlebihan (mis. "aaaaaaa...")
        if (preg_match('/(.)\1{14,}/u', $text)) {
            return true;
        }

        return false;
    }

    public function guestCheckInPage(string $slug, string $kode)
    {
        $data = Data::where('slug', $slug)->firstOrFail();
        $tamu = Tamu::where('data_id', $data->id)->whereNotNull('kode')->where('kode', $kode)->firstOrFail();

        return view('tema.guest-checkin', [
            'data' => $data,
            'tamu' => $tamu,
            'coupleNames' => $data->couple_name ?: $data->title,
            'checkInUrl' => route('guest.checkin.confirm', ['slug' => $data->slug, 'kode' => $tamu->kode]),
        ]);
    }

    public function guestCheckInConfirm(Request $request, string $slug, string $kode)
    {
        $data = Data::where('slug', $slug)->firstOrFail();
        $tamu = Tamu::where('data_id', $data->id)->whereNotNull('kode')->where('kode', $kode)->firstOrFail();

        if (! $tamu->waktu_kehadiran) {
            $tamu->update([
                'waktu_kehadiran' => now(),
                'check_in_by' => 'Check-in Mandiri',
            ]);
            session()->flash('checkin_status', 'success');
        } else {
            session()->flash('checkin_status', 'already');
        }

        return redirect()->route('guest.checkin', ['slug' => $data->slug, 'kode' => $tamu->kode]);
    }

    public function downloadIcs(string $slug, CalendarService $calendarService)
    {
        $data = Data::with(['eventType', 'birthdayProfile', 'pria', 'wanita', 'acara'])->where('slug', $slug)->firstOrFail();

        $calData = $calendarService->getEventCalendarData($data);
        $icsContent = $calendarService->buildIcsContent(
            $calData['title'],
            $calData['start'],
            $calData['end'],
            $calData['details'],
            $calData['location'],
            url('/u/' . $slug)
        );

        $filename = 'event_' . Str::slug($slug) . '.ics';

        return response($icsContent, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function normalizeAttendanceStatus(string $status): string
    {
        return match (Str::lower(str_replace(' ', '_', $status))) {
            'hadir', 'datang_dong' => 'hadir',
            'tidak_hadir', 'tidak_datang' => 'tidak_hadir',
            default => 'ragu',
        };
    }

    private function saveDoaError(Request $request, string $message, int $status)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return redirect()->back()->with('error', $message);
    }
}
