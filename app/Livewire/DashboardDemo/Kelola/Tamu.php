<?php

namespace App\Livewire\DashboardDemo\Kelola;

use App\Livewire\DashboardDemo\Kelola\Concerns\LoadsOwnedInvitation;
use App\Models\KelolaUndangan\FiturUcapan;
use App\Models\KelolaUndangan\Tamu as TamuModel;
use App\Models\KelolaUndangan\Ucapan as KelolaUndanganUcapan;
use App\Models\teksWhatsApp;
use App\Services\InvitationMessageRenderer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Tamu extends Component
{
    use LoadsOwnedInvitation;
    use WithFileUploads;
    use WithPagination;

    #[Locked]
    public int $dataId;

    #[Url(as: 'tab')]
    public string $activeTab = 'daftar';

    // Tamu (Tab 1) Properties
    public string $nama = '';
    public string $whatsapp = '';
    public string $sesi = '';
    public string $query = '';
    public ?TamuModel $undang = null;
    public ?int $idTamu = null;
    public string $slug = '';
    public array $invite = [];
    public string $title = 'Add Tamu';
    public bool $canShareInvitation = false;
    public $csvFile = null;

    // RSVP (Tab 2) Properties
    public string $rsvpFilter = 'all';
    public string $rsvpSearch = '';

    // Ucapan (Tab 3) Properties
    public ?FiturUcapan $fitUcapan = null;
    public string $ucapanQuery = '';
    public array $balas = [];

    public function updatedQuery(): void
    {
        $this->resetPage('tamuPage');
    }

    public function updatedRsvpSearch(): void
    {
        $this->resetPage('rsvpPage');
    }

    public function updatedUcapanQuery(): void
    {
        $this->resetPage('ucapanPage');
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['daftar', 'rsvp', 'ucapan'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function mount(string $id): void
    {
        $data = $this->ownedInvitationByUid($id);
        $this->dataId = $data->id;
        $this->canShareInvitation = $data->canBeShared();

        $initialTab = request()->query('tab');
        if (in_array($initialTab, ['daftar', 'rsvp', 'ucapan'], true)) {
            $this->activeTab = $initialTab;
        }

        $this->loadFeatureSettings();
    }

    public function loadFeatureSettings(): void
    {
        $this->authorizeInvitationState();
        $this->fitUcapan = FiturUcapan::where('data_id', $this->dataId)->first();
    }

    public function close(): void
    {
        $this->dispatch('close-modal', name: 'delete-modal');
        $this->dispatch('close-modal', name: 'tamu-modal');
        $this->dispatch('close-modal', name: 'share-modal');
        $this->dispatch('close-modal', name: 'import-tamu-modal');
        $this->csvFile = null;
    }

    protected function normalizeWhatsAppNumber(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }
        $cleaned = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($cleaned, '08')) {
            return '628' . substr($cleaned, 2);
        }
        return $cleaned;
    }

    // ==========================================
    // TAMU (TAB 1) ACTIONS
    // ==========================================

    public function shareWA(int $id): void
    {
        $this->authorizeInvitationState();
        $tamu = TamuModel::where('data_id', $this->dataId)->findOrFail($id);

        $data = $this->ownedInvitationById($this->dataId, ['eventType', 'pria', 'wanita', 'birthdayProfile', 'eventDetail']);

        if (!$data?->canBeShared()) {
            session()->flash('error', 'Undangan belum aktif, link belum bisa dibagikan.');
            return;
        }

        $pesan = teksWhatsApp::where('data_id', $this->dataId)->first()?->pesan;
        $pesanFinal = app(InvitationMessageRenderer::class)->render($data, $tamu, $pesan);

        $targetPhone = $this->normalizeWhatsAppNumber($tamu->nomor);
        if (empty($targetPhone)) {
            session()->flash('error', 'Nomor WhatsApp tamu belum diisi atau tidak valid.');
            return;
        }

        $pesanEncoded = rawurlencode($pesanFinal);
        $whatsappUrl = "https://wa.me/{$targetPhone}?text={$pesanEncoded}";

        $this->dispatch('open-new-tab', ['url' => $whatsappUrl]);
    }

    public function delete(string $kode): void
    {
        $this->authorizeInvitationState();
        if (trim($kode) === '') {
            session()->flash('error', 'Tamu tidak valid.');
            return;
        }
        $tamu = TamuModel::where('data_id', $this->dataId)
            ->whereNotNull('kode')
            ->where('kode', $kode)
            ->firstOrFail();
        $tamu->delete();
        session()->flash('message', 'Tamu berhasil dihapus.');
    }

    public function shareTamu(int $id): void
    {
        $this->authorizeInvitationState();
        $this->undang = TamuModel::with('data')->where('data_id', $this->dataId)->findOrFail($id);

        if (!$this->undang?->data?->canBeShared()) {
            session()->flash('error', 'Undangan belum aktif, link belum bisa dibagikan.');
            return;
        }

        $this->invite = [$this->undang->nama, $this->undang->kode];
        $this->slug = url('/u') . '/' . $this->undang->data->slug . '/' . $this->undang->kode;
        $this->dispatch('open-modal', name: 'share-modal');
    }

    public function EditTamu(int $id): void
    {
        $this->authorizeInvitationState();
        $tamu = TamuModel::where('data_id', $this->dataId)->findOrFail($id);

        $this->idTamu = $tamu->id;
        $this->nama = $tamu->nama;
        $this->whatsapp = $tamu->nomor ?? '';
        $this->sesi = $tamu->sesi ?? '';
        $this->title = 'Edit Tamu';
        $this->resetValidation();

        $this->dispatch('open-modal', name: 'tamu-modal');
    }

    public function openAddTamu(): void
    {
        $this->resetField();
        $this->title = 'Add Tamu';
        $this->dispatch('open-modal', name: 'tamu-modal');
    }

    public function save(): void
    {
        $this->authorizeInvitationState();
        $this->validate([
            'nama' => 'required|string|max:255',
            'whatsapp' => 'nullable|string|max:30',
            'sesi' => 'nullable|string|max:50',
        ], [
            'nama.required' => 'Nama tamu wajib diisi.',
        ]);

        $normalizedPhone = $this->normalizeWhatsAppNumber($this->whatsapp);
        $sesiVal = trim($this->sesi) ?: null;

        $tamu = $this->idTamu ? TamuModel::where('data_id', $this->dataId)->where('id', $this->idTamu)->first() : null;

        if ($tamu) {
            $tamu->update([
                'nama' => trim($this->nama),
                'nomor' => $normalizedPhone,
                'sesi' => $sesiVal,
            ]);
            session()->flash('message', 'Tamu berhasil diperbarui.');
        } else {
            $this->createGuestWithUniqueCode([
                'nama' => trim($this->nama),
                'nomor' => $normalizedPhone,
                'sesi' => $sesiVal,
                'slug' => Str::slug($this->nama),
            ]);
            session()->flash('message', 'Tamu berhasil ditambahkan.');
        }

        $this->resetField();
        $this->dispatch('close-modal', name: 'tamu-modal');
    }

    public function resetField(): void
    {
        $this->nama = '';
        $this->whatsapp = '';
        $this->sesi = '';
        $this->idTamu = null;
        $this->title = 'Add Tamu';
        $this->resetValidation();
    }

    private function generateGuestCode(): string
    {
        do {
            $kode = Str::lower(Str::random(12));
        } while (TamuModel::where('data_id', $this->dataId)->where('kode', $kode)->exists());

        return $kode;
    }

    private function createGuestWithUniqueCode(array $attributes): TamuModel
    {
        $attempts = 0;

        while (true) {
            $attempts++;
            try {
                return TamuModel::create(array_merge($attributes, [
                    'data_id' => $this->dataId,
                    'kode' => $this->generateGuestCode(),
                ]));
            } catch (\Illuminate\Database\QueryException $e) {
                if ($attempts >= 3) {
                    throw $e;
                }
            }
        }
    }

    public function openImportModal(): void
    {
        $this->csvFile = null;
        $this->resetValidation();
        $this->dispatch('open-modal', name: 'import-tamu-modal');
    }

    public function downloadTemplateCsv()
    {
        $filename = 'template_import_tamu.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Nama', 'WhatsApp', 'Sesi']);
            fputcsv($handle, ['Budi Santoso', '081234567890', 'Sesi 1']);
            fputcsv($handle, ['Siti Aminah', '628987654321', 'Sesi 2']);
            fputcsv($handle, ['Ahmad Dahlan', '', 'Keluarga']);
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function importCsv(): void
    {
        $this->authorizeInvitationState();
        $this->validate([
            'csvFile' => 'required|file|mimes:csv,txt|max:2048',
        ], [
            'csvFile.required' => 'Pilih file CSV untuk diimpor.',
            'csvFile.mimes' => 'File harus berformat .csv atau .txt',
            'csvFile.max' => 'Ukuran file maksimal 2MB.',
        ]);

        $path = $this->csvFile->getRealPath();
        $handle = fopen($path, 'r');
        if ($handle === false) {
            session()->flash('error', 'Gagal membaca file CSV.');
            return;
        }

        $importedCount = 0;
        $skippedCount = 0;
        $rowNumber = 0;

        try {
            DB::transaction(function () use ($handle, &$importedCount, &$skippedCount, &$rowNumber) {
                while (($row = fgetcsv($handle, 0, ',')) !== false) {
                    $rowNumber++;
                    if ($rowNumber === 1 && isset($row[0])) {
                        $firstCol = strtolower(trim(preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row[0])));
                        if ($firstCol === 'nama' || $firstCol === 'name') {
                            continue;
                        }
                    }

                    $name = isset($row[0]) ? trim($row[0]) : '';
                    $rawPhone = isset($row[1]) ? trim($row[1]) : '';
                    $sesi = isset($row[2]) ? trim($row[2]) : '';

                    $validator = Validator::make(
                        ['nama' => $name, 'sesi' => $sesi],
                        ['nama' => 'required|string|max:255', 'sesi' => 'nullable|string|max:50']
                    );

                    if ($validator->fails()) {
                        $skippedCount++;
                        continue;
                    }

                    $normalizedPhone = $this->normalizeWhatsAppNumber($rawPhone);

                    $this->createGuestWithUniqueCode([
                        'nama' => $name,
                        'nomor' => $normalizedPhone,
                        'sesi' => $sesi ?: null,
                        'slug' => Str::slug($name),
                    ]);

                    $importedCount++;
                }
            });
        } catch (\Throwable $e) {
            report($e);
            fclose($handle);
            $this->csvFile = null;
            session()->flash('error', 'Gagal mengimpor data tamu. Periksa kembali isi file CSV Anda.');
            return;
        }

        fclose($handle);
        $this->csvFile = null;
        $this->dispatch('close-modal', name: 'import-tamu-modal');

        if ($importedCount > 0) {
            $message = "Berhasil mengimpor {$importedCount} tamu baru.";
            if ($skippedCount > 0) {
                $message .= " {$skippedCount} baris dilewati karena tidak valid.";
            }
            session()->flash('message', $message);
        } else {
            session()->flash('error', 'Tidak ada data tamu yang valid untuk diimpor dari file CSV.');
        }
    }

    public function exportCsv()
    {
        $this->authorizeInvitationState();
        $invitation = $this->ownedInvitationById($this->dataId);
        $tamus = TamuModel::where('data_id', $this->dataId)
            ->with(['ucapan'])
            ->lazyById(500);

        $filename = 'tamu_' . ($invitation->slug ?: 'undangan') . '_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($tamus, $invitation) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Nama Tamu', 'WhatsApp', 'Kode Tamu', 'Status RSVP', 'Jumlah Hadir', 'Link Undangan']);

            foreach ($tamus as $tamu) {
                $statusRsvp = 'Belum Konfirmasi';
                $jumlahHadir = '-';
                if ($tamu->ucapan) {
                    $rawStatus = strtolower($tamu->ucapan->status ?? '');
                    $statusRsvp = match ($rawStatus) {
                        'hadir', 'yes' => 'Hadir',
                        'tidak', 'tidak_hadir', 'no' => 'Tidak Hadir',
                        'ragu', 'maybe', 'akan hadir' => 'Ragu-ragu',
                        default => ucfirst($tamu->ucapan->status ?? 'Belum Konfirmasi')
                    };
                    $jumlahHadir = in_array($rawStatus, ['hadir', 'yes', 'ragu', 'maybe'])
                        ? (string) ($tamu->ucapan->jumlah_hadir ?: 1)
                        : '0';
                }

                $link = url('/u/' . $invitation->slug . '/' . $tamu->kode);

                fputcsv($handle, [
                    $tamu->nama,
                    $tamu->nomor ?: '-',
                    $tamu->kode,
                    $statusRsvp,
                    $jumlahHadir,
                    $link,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    // ==========================================
    // RSVP (TAB 2) ACTIONS
    // ==========================================

    public function setRsvpFilter(string $filter): void
    {
        $this->rsvpFilter = $filter;
        $this->resetPage('rsvpPage');
    }

    // ==========================================
    // UCAPAN (TAB 3) ACTIONS
    // ==========================================

    public function updateFiturUcapan(int $id, bool $isFitur, string $column): void
    {
        $this->authorizeInvitationState();
        abort_unless(in_array($column, ['isActive', 'publicIsActive', 'viewIsActive'], true), 422);

        FiturUcapan::updateOrCreate(
            ['data_id' => $this->dataId],
            [$column => $isFitur]
        );

        $this->loadFeatureSettings();
        session()->flash('message', 'Pengaturan ucapan berhasil diperbarui.');
    }

    public function tanggapi(int $id): void
    {
        $this->authorizeInvitationState();

        $this->validate([
            'balas.' . $id => 'nullable|string|max:1000',
        ], [
            'balas.' . $id . '.max' => 'Balasan tidak boleh melebihi 1000 karakter.',
        ]);

        $balas = trim((string) ($this->balas[$id] ?? ''));
        $ucapan = KelolaUndanganUcapan::where('data_id', $this->dataId)->findOrFail($id);
        $ucapan->balas = $balas !== '' ? $balas : null;
        $ucapan->save();

        unset($this->balas[$id]);
        session()->flash('message', 'Balasan ucapan berhasil disimpan.');
    }

    public function deleteUcapan(int $id): void
    {
        $this->authorizeInvitationState();
        $delete = KelolaUndanganUcapan::with('tamu')->where('data_id', $this->dataId)->findOrFail($id);
        $namaTamu = $delete->tamu?->nama ?? 'Tamu';
        $delete->delete();
        session()->flash('message', 'Ucapan & Doa dari ' . $namaTamu . ' berhasil dihapus.');
    }

    public function render()
    {
        $this->authorizeInvitationState();

        // 1. Data Tamu (Tab 1)
        $tamuList = TamuModel::where('data_id', $this->dataId)
            ->with('ucapans')
            ->when(!empty(trim($this->query)), function ($q) {
                $searchTerm = '%' . trim($this->query) . '%';
                $q->where(function ($sub) use ($searchTerm) {
                    $sub->where('nama', 'LIKE', $searchTerm)
                        ->orWhere('nomor', 'LIKE', $searchTerm)
                        ->orWhere('kode', 'LIKE', $searchTerm);
                });
            })
            ->latest('id')
            ->paginate(10, ['*'], 'tamuPage');

        // 2. Data RSVP & Kehadiran (Tab 2)
        $statusMap = [
            'Hadir' => ['Hadir', 'hadir', 'yes'],
            'Tidak Hadir' => ['Tidak Hadir', 'tidak_hadir', 'tidak', 'no', 'tidak_datang'],
            'Ragu' => ['Akan Hadir', 'akan hadir', 'ragu', 'maybe'],
        ];

        // Hitung rekap berdasarkan ucapan terakhir per tamu agar tamu dengan
        // lebih dari satu ucapan tidak menggandakan angka.
        $latestPerTamu = fn () => KelolaUndanganUcapan::query()
            ->selectRaw('MAX(id)')
            ->where('data_id', $this->dataId)
            ->groupBy('tamu_id');

        $rsvpLatest = fn () => KelolaUndanganUcapan::query()
            ->where('data_id', $this->dataId)
            ->whereIn('id', $latestPerTamu());

        $totalTamu = TamuModel::where('data_id', $this->dataId)->count();
        $totalHadir = $rsvpLatest()->whereIn('status', $statusMap['Hadir'])->count();
        $totalPaxHadir = (int) $rsvpLatest()->whereIn('status', $statusMap['Hadir'])->sum('jumlah_hadir');
        $totalTidakHadir = $rsvpLatest()->whereIn('status', $statusMap['Tidak Hadir'])->count();
        $totalAkanHadir = $rsvpLatest()->whereIn('status', $statusMap['Ragu'])->count();
        $totalRespon = $rsvpLatest()->count();
        $totalBelumRespon = max(0, $totalTamu - $totalRespon);

        $rsvpList = KelolaUndanganUcapan::with('tamu')
            ->where('data_id', $this->dataId)
            ->when($this->rsvpFilter !== 'all', function ($q) use ($statusMap) {
                $q->whereIn('status', $statusMap[$this->rsvpFilter] ?? [$this->rsvpFilter]);
            })
            ->when(!empty(trim($this->rsvpSearch)), function ($q) {
                $term = '%' . trim($this->rsvpSearch) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('ucapan', 'LIKE', $term)
                        ->orWhere('status', 'LIKE', $term)
                        ->orWhereHas('tamu', fn ($t) => $t->where('nama', 'LIKE', $term));
                });
            })
            ->latest('id')
            ->paginate(10, ['*'], 'rsvpPage');

        // 3. Data Doa & Ucapan (Tab 3)
        $ucapanList = KelolaUndanganUcapan::with('tamu')
            ->where('data_id', $this->dataId)
            ->when(!empty(trim($this->ucapanQuery)), function ($query) {
                $searchTerm = '%' . trim($this->ucapanQuery) . '%';
                $query->where(function ($sub) use ($searchTerm) {
                    $sub->where('ucapan', 'LIKE', $searchTerm)
                        ->orWhere('status', 'LIKE', $searchTerm)
                        ->orWhere('balas', 'LIKE', $searchTerm)
                        ->orWhereHas('tamu', fn ($q) => $q->where('nama', 'LIKE', $searchTerm));
                });
            })
            ->latest('id')
            ->paginate(8, ['*'], 'ucapanPage');

        return view('livewire.dashboard.kelola.tamu', [
            'tamu' => $tamuList,
            'rsvpList' => $rsvpList,
            'ucapanList' => $ucapanList,
            'totalTamu' => $totalTamu,
            'totalHadir' => $totalHadir,
            'totalPaxHadir' => $totalPaxHadir,
            'totalTidakHadir' => $totalTidakHadir,
            'totalAkanHadir' => $totalAkanHadir,
            'totalRespon' => $totalRespon,
            'totalBelumRespon' => $totalBelumRespon,
        ])->layout('components.layouts.user-new', [
            'headerTitle' => 'Manajemen Tamu & RSVP',
        ]);
    }
}
