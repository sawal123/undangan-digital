<?php

namespace App\Livewire\Ucapan;

use App\Models\KelolaUndangan\FiturUcapan;
use App\Models\KelolaUndangan\Tamu;
use App\Models\KelolaUndangan\Ucapan as KelolaUndanganUcapan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Ucapan extends Component
{
    #[Locked]
    public $dataId;

    public $kode;

    public $nama;

    public $ucapan;

    public $status;

    public $publicIsActive;

    public $viewIsActive;

    public $isActive;

    public $tamu;

    public bool $invitationIsActive = false;

    public $success = false;

    public $error = false;

    public $message;

    protected $rules = [
        'nama' => 'required|string|max:50',
        'ucapan' => 'required|string|max:255',
        'status' => 'required|string|max:255',
    ];

    protected $messages = [
        'nama.required' => 'Nama tidak boleh kosong.',
        'ucapan.required' => 'Ucapan tidak boleh kosong.',
        'ucapan.max' => 'Ucapan tidak boleh lebih dari 255 karakter.',
        'status.required' => 'Pilih Kehadiran Kamu.',
    ];

    public $theme;

    public function mount($data, $tamu, $kode = null)
    {
        $this->dataId = $data->id;
        $this->publicIsActive = $data->FiturUcapan->publicIsActive ?? true;
        $this->viewIsActive = $data->FiturUcapan->viewIsActive ?? true;
        $this->isActive = $data->FiturUcapan->isActive ?? false;
        $this->invitationIsActive = $data->canBeShared();
        $this->tamu = $tamu;
        $this->kode = $kode;
        $this->nama = $tamu; // isi default kalau ada
        $this->theme = Str::afterLast($data->theme->demo, '.'); // hasil: flowerone
        $this->status = 'Datang Dong';
        // dd($data);
    }

    public function save()
    {
        $this->validate([
            'nama' => 'required|string|max:50',
            'ucapan' => 'required|string|max:255',
            'status' => ['required', Rule::in(['hadir', 'tidak_hadir', 'tidak_datang', 'Hadir', 'Tidak Hadir', 'ragu', 'Datang Dong'])],
        ]);
        $status = $this->normalizeAttendanceStatus($this->status);

        $ucapanText = (string) $this->ucapan;
        if (preg_match('#(https?://|www\.|\.(com|id|net|org|xyz|link|shop)\b)#i', $ucapanText) || preg_match('/(.)\1{14,}/u', $ucapanText)) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Ucapan terdeteksi sebagai spam. Mohon tulis pesan tanpa tautan.',
            ]);

            return;
        }

        if (! $this->invitationIsActive || ! $this->isActive) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Fitur ucapan tidak tersedia.',
            ]);

            return;
        }

        $fitur = FiturUcapan::where('data_id', $this->dataId)->first();

        if (! $fitur) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Fitur ucapan tidak tersedia.',
            ]);

            return;
        }

        $tamu = null;
        $addTamu = null;

        if ($this->kode) {
            $tamu = Tamu::where('data_id', $this->dataId)->where('kode', $this->kode)->first();
        }

        $isPublicActive = $fitur->publicIsActive ?? true;

        $rateKey = 'ucapan:' . $this->dataId . ':' . ($tamu?->id ? 'tamu:' . $tamu->id : 'kode:' . ($this->kode ?: request()->ip()));
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Terlalu banyak mengirim ucapan. Coba lagi beberapa menit lagi.',
            ]);

            return;
        }

        if (! $tamu && ! $isPublicActive) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Anda Tidak Masuk Dalam Daftar Tamu Yang Diundang.',
            ]);

            return;
        }

        $isDuplicate = DB::transaction(function () use ($tamu, &$addTamu, $isPublicActive, $status) {
            $guestName = $tamu?->nama ?? $this->nama;

            $duplicate = KelolaUndanganUcapan::where('data_id', $this->dataId)
                ->where('ucapan', $this->ucapan)
                ->where('created_at', '>=', now()->subMinute())
                ->whereHas('tamu', function ($query) use ($guestName, $tamu) {
                    if ($tamu) {
                        $query->whereKey($tamu->id);

                        return;
                    }

                    $query->whereRaw('LOWER(nama) = ?', [Str::lower((string) $guestName)]);
                })
                ->exists();

            if ($duplicate) {
                return true;
            }

            if (! $tamu && $isPublicActive) {
                $addTamu = Tamu::create([
                    'data_id' => $this->dataId,
                    'kode' => Str::lower(Str::random(12)),
                    'nama' => $this->nama,
                    'slug' => Str::slug($this->nama),
                ]);
            }

            KelolaUndanganUcapan::create([
                'data_id' => $this->dataId,
                'tamu_id' => $tamu ? $tamu->id : $addTamu->id,
                'ucapan' => $this->ucapan,
                'status' => $status,
            ]);

            return false;
        });

        if ($isDuplicate) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Ucapan yang sama sudah dikirim.',
            ]);

            return;
        }

        RateLimiter::hit($rateKey, 600);

        // reset form setelah simpan
        $this->reset(['nama', 'ucapan', 'status']);
        $this->success = true;
        $this->error = false;
        $this->message = 'Ucapan berhasil dikirim!';
    }

    public function render()
    {

        $u = KelolaUndanganUcapan::where('data_id', $this->dataId)
            ->where('is_approved', true)
            ->with('tamu')
            ->orderByDesc('is_pinned')
            ->orderBy('created_at', 'desc')
            ->get();

        $view = 'livewire.ucapan.' . $this->theme;
        if (!\Illuminate\Support\Facades\View::exists($view)) {
            $view = 'livewire.ucapan.darksweet';
        }

        return view($view, [
            'listUcapan' => $u,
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
}
