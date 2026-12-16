<?php

namespace App\Livewire\DashboardDemo\Kelola;

use App\Livewire\DashboardDemo\Kelola\Concerns\LoadsOwnedInvitation;
use App\Models\KelolaUndangan\Tamu;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BukuTamu extends Component
{
    use LoadsOwnedInvitation;
    use WithPagination;

    #[Locked]
    public int $dataId;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'status')]
    public string $filter = 'all'; // all, hadir, belum

    public string $qrInput = '';
    public ?array $lastCheckedIn = null;
    public ?string $alertMessage = null;
    public ?string $alertType = null; // success, error, warning

    public function mount(string $id): void
    {
        $this->dataId = $this->ownedInvitationByUid($id)->id;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        if (in_array($filter, ['all', 'hadir', 'belum'], true)) {
            $this->filter = $filter;
            $this->resetPage();
        }
    }

    public function checkIn(int $tamuId): void
    {
        $this->authorizeInvitationState();
        $tamu = Tamu::where('data_id', $this->dataId)->findOrFail($tamuId);

        $tamu->update([
            'waktu_kehadiran' => now(),
            'check_in_by' => auth()->user()?->name ?? 'Panitia Meja Tamu',
        ]);

        $this->lastCheckedIn = [
            'nama' => $tamu->nama,
            'kode' => $tamu->kode,
            'sesi' => $tamu->sesi,
            'waktu' => now()->format('H:i:s'),
        ];
        $this->alertMessage = "Check-in berhasil untuk {$tamu->nama}!";
        $this->alertType = 'success';
        $this->dispatch('checkin-success', guest: $this->lastCheckedIn);
    }

    public function cancelCheckIn(int $tamuId): void
    {
        $this->authorizeInvitationState();
        $tamu = Tamu::where('data_id', $this->dataId)->findOrFail($tamuId);

        $tamu->update([
            'waktu_kehadiran' => null,
            'check_in_by' => null,
        ]);

        $this->alertMessage = "Status check-in {$tamu->nama} dibatalkan.";
        $this->alertType = 'warning';
    }

    public function checkInByCode(?string $code = null): void
    {
        $this->authorizeInvitationState();
        $targetCode = trim($code ?: $this->qrInput);

        if (empty($targetCode)) {
            $this->alertMessage = 'Kode tamu tidak boleh kosong.';
            $this->alertType = 'error';
            return;
        }

        // QR check-in mandiri berisi URL /u/{slug}/checkin/{kode} — ambil kodenya
        if (str_contains($targetCode, '/checkin/')) {
            $path = parse_url($targetCode, PHP_URL_PATH) ?: $targetCode;
            $targetCode = trim(basename(rtrim($path, '/')), " \t\n\r\0\x0B/");
        }

        // Cari tamu berdasarkan kode, nomor WhatsApp, atau ID
        $tamu = Tamu::where('data_id', $this->dataId)
            ->where(function ($q) use ($targetCode) {
                $q->where('kode', $targetCode)
                  ->orWhere('nomor', $targetCode)
                  ->orWhere('id', is_numeric($targetCode) ? (int) $targetCode : 0);
            })
            ->first();

        if (!$tamu) {
            $this->alertMessage = "Tamu dengan kode/nomor '{$targetCode}' tidak ditemukan dalam daftar undangan.";
            $this->alertType = 'error';
            $this->dispatch('checkin-error', message: $this->alertMessage);
            return;
        }

        if ($tamu->waktu_kehadiran) {
            $waktu = Carbon::parse($tamu->waktu_kehadiran)->format('H:i');
            $this->lastCheckedIn = [
                'nama' => $tamu->nama,
                'kode' => $tamu->kode,
                'sesi' => $tamu->sesi,
                'waktu' => $waktu,
                'is_duplicate' => true,
            ];
            $this->alertMessage = "Perhatian: {$tamu->nama} sudah pernah check-in sebelumnya pada pukul {$waktu} WIB.";
            $this->alertType = 'warning';
            $this->qrInput = '';
            $this->dispatch('checkin-warning', guest: $this->lastCheckedIn);
            return;
        }

        $tamu->update([
            'waktu_kehadiran' => now(),
            'check_in_by' => auth()->user()?->name ?? 'Panitia Meja Tamu (Scanner)',
        ]);

        $this->lastCheckedIn = [
            'nama' => $tamu->nama,
            'kode' => $tamu->kode,
            'sesi' => $tamu->sesi,
            'waktu' => now()->format('H:i:s'),
            'is_duplicate' => false,
        ];
        $this->alertMessage = "Selamat datang, {$tamu->nama}! Check-in berhasil.";
        $this->alertType = 'success';
        $this->qrInput = '';
        $this->dispatch('checkin-success', guest: $this->lastCheckedIn);
    }

    public function dismissAlert(): void
    {
        $this->alertMessage = null;
        $this->alertType = null;
    }

    public function exportAttendance()
    {
        $this->authorizeInvitationState();
        $invitation = $this->ownedInvitationById($this->dataId);

        $filename = 'buku_tamu_' . ($invitation->slug ?: 'undangan') . '_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Nama Tamu', 'Kode', 'WhatsApp', 'Sesi', 'Status Kehadiran', 'Waktu Check-In', 'Petugas']);

            $tamus = Tamu::where('data_id', $this->dataId)
                ->orderByRaw('waktu_kehadiran IS NULL, waktu_kehadiran ASC')
                ->cursor();

            foreach ($tamus as $tamu) {
                fputcsv($handle, [
                    $tamu->nama,
                    $tamu->kode,
                    $tamu->nomor ?: '-',
                    $tamu->sesi ?: '-',
                    $tamu->waktu_kehadiran ? 'Hadir di Lokasi' : 'Belum Check-In',
                    $tamu->waktu_kehadiran ? Carbon::parse($tamu->waktu_kehadiran)->format('Y-m-d H:i:s') : '-',
                    $tamu->check_in_by ?: '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function render(): View
    {
        $invitation = $this->authorizeInvitationState();

        // 1. Hitung Statistik Kehadiran Hari-H
        $totalTamu = Tamu::where('data_id', $this->dataId)->count();
        $totalCheckedIn = Tamu::where('data_id', $this->dataId)->whereNotNull('waktu_kehadiran')->count();
        $totalBelumCheckIn = max(0, $totalTamu - $totalCheckedIn);
        $persenHadir = $totalTamu > 0 ? round(($totalCheckedIn / $totalTamu) * 100, 1) : 0;

        // 2. Daftar Tamu dengan Pencarian dan Filter
        $tamuList = Tamu::where('data_id', $this->dataId)
            ->with('ucapan')
            ->when(!empty(trim($this->search)), function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('nama', 'LIKE', $term)
                        ->orWhere('kode', 'LIKE', $term)
                        ->orWhere('nomor', 'LIKE', $term)
                        ->orWhere('sesi', 'LIKE', $term);
                });
            })
            ->when($this->filter === 'hadir', function ($q) {
                $q->whereNotNull('waktu_kehadiran');
            })
            ->when($this->filter === 'belum', function ($q) {
                $q->whereNull('waktu_kehadiran');
            })
            ->orderByRaw('waktu_kehadiran IS NULL, waktu_kehadiran DESC')
            ->latest('id')
            ->paginate(15);

        return view('livewire.dashboard.kelola.buku-tamu', [
            'invitation' => $invitation,
            'dataId' => $this->dataId,
            'totalTamu' => $totalTamu,
            'totalCheckedIn' => $totalCheckedIn,
            'totalBelumCheckIn' => $totalBelumCheckIn,
            'persenHadir' => $persenHadir,
            'tamuList' => $tamuList,
        ])->layout('components.layouts.user-new', [
            'headerTitle' => 'Buku Tamu Digital & QR Check-In (Hari-H)',
        ]);
    }
}
