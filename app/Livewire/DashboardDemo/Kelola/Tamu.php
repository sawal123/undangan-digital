<?php

namespace App\Livewire\DashboardDemo\Kelola;

use App\Livewire\DashboardDemo\Kelola\Concerns\LoadsOwnedInvitation;
use App\Models\KelolaUndangan\Acara as AcaraModel;
use App\Models\KelolaUndangan\FiturUcapan;
use App\Models\KelolaUndangan\Tamu as TamuModel;
use App\Models\KelolaUndangan\Ucapan as KelolaUndanganUcapan;
use App\Models\teksWhatsApp;
use App\Services\InvitationMessageRenderer;
use App\Services\SimplePdfWriter;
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
    public string $rsvpAcaraFilter = 'all';

    // Ucapan (Tab 3) Properties
    public ?FiturUcapan $fitUcapan = null;
    public string $ucapanQuery = '';
    public array $balas = [];
    public int $lastSeenUcapanId = 0;
    public int $newUcapanCount = 0;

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
            if ($tab === 'ucapan') {
                $this->markUcapanSeen();
            }
        }
    }

    public function pollNewUcapan(): void
    {
        if ($this->activeTab === 'ucapan') {
            $this->markUcapanSeen();
            return;
        }

        $this->newUcapanCount = KelolaUndanganUcapan::where('data_id', $this->dataId)
            ->where('id', '>', $this->lastSeenUcapanId)
            ->count();
    }

    public function markUcapanSeen(): void
    {
        $this->lastSeenUcapanId = (int) KelolaUndanganUcapan::where('data_id', $this->dataId)->max('id');
        $this->newUcapanCount = 0;
    }

    public function setRsvpAcaraFilter(string $filter): void
    {
        $this->rsvpAcaraFilter = $filter;
        $this->resetPage('rsvpPage');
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
        $this->lastSeenUcapanId = (int) KelolaUndanganUcapan::where('data_id', $this->dataId)->max('id');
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

    private function latestRsvpRows()
    {
        $latestPerTamu = KelolaUndanganUcapan::query()
            ->selectRaw('MAX(id)')
            ->where('data_id', $this->dataId)
            ->groupBy('tamu_id');

        return KelolaUndanganUcapan::query()
            ->where('data_id', $this->dataId)
            ->whereIn('id', $latestPerTamu)
            ->with(['tamu', 'acara'])
            ->get();
    }

    private function rsvpStatusLabel(?string $status): string
    {
        $s = strtolower((string) $status);

        if (in_array($s, ['hadir', 'yes'], true)) {
            return 'Hadir';
        }
        if (in_array($s, ['tidak_hadir', 'tidak_datang', 'tidak hadir', 'tidak', 'no'], true)) {
            return 'Berhalangan';
        }

        return 'Ragu-ragu';
    }

    public function exportRsvpExcel()
    {
        $this->authorizeInvitationState();
        $invitation = $this->ownedInvitationById($this->dataId);
        $rows = $this->latestRsvpRows();
        $acaras = AcaraModel::where('data_id', $this->dataId)->orderBy('id')->get();
        $filename = 'rekap_rsvp_' . ($invitation->slug ?: 'undangan') . '_' . date('Ymd_His') . '.xls';

        return response()->streamDownload(function () use ($rows, $invitation, $acaras) {
            $statusLabel = fn ($status) => $this->rsvpStatusLabel($status);
            $acaraName = fn ($id) => optional($acaras->firstWhere('id', $id))->nama_acara ?? 'Umum / Semua Acara';

            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="utf-8"></head><body>';
            echo '<table border="1" cellpadding="4">';
            echo '<tr><th colspan="5" style="font-size:14pt;">Rekap RSVP — ' . e($invitation->title ?? $invitation->slug) . '</th></tr>';

            echo '<tr><td colspan="5"></td></tr>';
            echo '<tr><th>Acara</th><th>Hadir</th><th>Pax</th><th>Berhalangan</th><th>Ragu-ragu</th></tr>';
            foreach ($acaras as $ac) {
                $acRows = $rows->where('acara_id', $ac->id);
                $hadirRows = $acRows->filter(fn ($r) => $statusLabel($r->status) === 'Hadir');
                echo '<tr>'
                    . '<td>' . e($ac->nama_acara) . '</td>'
                    . '<td>' . $hadirRows->count() . '</td>'
                    . '<td>' . (int) $hadirRows->sum('jumlah_hadir') . '</td>'
                    . '<td>' . $acRows->filter(fn ($r) => $statusLabel($r->status) === 'Berhalangan')->count() . '</td>'
                    . '<td>' . $acRows->filter(fn ($r) => $statusLabel($r->status) === 'Ragu-ragu')->count() . '</td>'
                    . '</tr>';
            }
            $umumRows = $rows->whereNull('acara_id');
            if ($umumRows->isNotEmpty()) {
                $hadirUmum = $umumRows->filter(fn ($r) => $statusLabel($r->status) === 'Hadir');
                echo '<tr>'
                    . '<td>Umum / Semua Acara</td>'
                    . '<td>' . $hadirUmum->count() . '</td>'
                    . '<td>' . (int) $hadirUmum->sum('jumlah_hadir') . '</td>'
                    . '<td>' . $umumRows->filter(fn ($r) => $statusLabel($r->status) === 'Berhalangan')->count() . '</td>'
                    . '<td>' . $umumRows->filter(fn ($r) => $statusLabel($r->status) === 'Ragu-ragu')->count() . '</td>'
                    . '</tr>';
            }

            echo '<tr><td colspan="5"></td></tr>';
            echo '<tr><th>Nama Tamu</th><th>Acara</th><th>Status</th><th>Jumlah Hadir</th><th>Ucapan</th></tr>';
            foreach ($rows as $row) {
                echo '<tr>'
                    . '<td>' . e($row->tamu->nama ?? 'Tamu') . '</td>'
                    . '<td>' . e($acaraName($row->acara_id)) . '</td>'
                    . '<td>' . e($statusLabel($row->status)) . '</td>'
                    . '<td>' . (int) ($row->jumlah_hadir ?? 1) . '</td>'
                    . '<td>' . e($row->ucapan ?? '') . '</td>'
                    . '</tr>';
            }
            echo '</table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function exportRsvpPdf()
    {
        $this->authorizeInvitationState();
        $invitation = $this->ownedInvitationById($this->dataId);
        $rows = $this->latestRsvpRows();
        $acaras = AcaraModel::where('data_id', $this->dataId)->orderBy('id')->get();
        $filename = 'rekap_rsvp_' . ($invitation->slug ?: 'undangan') . '_' . date('Ymd_His') . '.pdf';

        $pdf = new SimplePdfWriter();
        $pageHeight = $pdf->height();
        $marginLeft = 36;
        $y = 40;

        $cut = function (string $text, int $max): string {
            $text = trim($text);
            return mb_strlen($text) > $max ? mb_substr($text, 0, $max - 3) . '...' : $text;
        };

        $pdf->text($marginLeft, $y, 'Rekap RSVP — ' . ($invitation->title ?? $invitation->slug), 16, true);
        $y += 20;
        $pdf->text($marginLeft, $y, 'Dicetak: ' . now()->translatedFormat('d F Y H:i'), 9);
        $y += 22;

        $pdf->text($marginLeft, $y, 'Rekap per Acara', 12, true);
        $y += 18;
        $pdf->text($marginLeft, $y, 'Acara', 9, true);
        $pdf->text($marginLeft + 300, $y, 'Hadir', 9, true);
        $pdf->text($marginLeft + 360, $y, 'Pax', 9, true);
        $pdf->text($marginLeft + 420, $y, 'Berhalangan', 9, true);
        $pdf->text($marginLeft + 530, $y, 'Ragu-ragu', 9, true);
        $y += 6;
        $pdf->line($marginLeft, $y, $pdf->width() - $marginLeft, $y);
        $y += 14;

        $acaraLines = [];
        foreach ($acaras as $ac) {
            $acRows = $rows->where('acara_id', $ac->id);
            $hadirRows = $acRows->filter(fn ($r) => $this->rsvpStatusLabel($r->status) === 'Hadir');
            $acaraLines[] = [
                'nama' => $ac->nama_acara,
                'hadir' => $hadirRows->count(),
                'pax' => (int) $hadirRows->sum('jumlah_hadir'),
                'tidak' => $acRows->filter(fn ($r) => $this->rsvpStatusLabel($r->status) === 'Berhalangan')->count(),
                'ragu' => $acRows->filter(fn ($r) => $this->rsvpStatusLabel($r->status) === 'Ragu-ragu')->count(),
            ];
        }
        $umumRows = $rows->whereNull('acara_id');
        if ($umumRows->isNotEmpty()) {
            $hadirUmum = $umumRows->filter(fn ($r) => $this->rsvpStatusLabel($r->status) === 'Hadir');
            $acaraLines[] = [
                'nama' => 'Umum / Semua Acara',
                'hadir' => $hadirUmum->count(),
                'pax' => (int) $hadirUmum->sum('jumlah_hadir'),
                'tidak' => $umumRows->filter(fn ($r) => $this->rsvpStatusLabel($r->status) === 'Berhalangan')->count(),
                'ragu' => $umumRows->filter(fn ($r) => $this->rsvpStatusLabel($r->status) === 'Ragu-ragu')->count(),
            ];
        }

        foreach ($acaraLines as $line) {
            $pdf->text($marginLeft, $y, $cut($line['nama'], 45), 9);
            $pdf->text($marginLeft + 300, $y, (string) $line['hadir'], 9);
            $pdf->text($marginLeft + 360, $y, (string) $line['pax'], 9);
            $pdf->text($marginLeft + 420, $y, (string) $line['tidak'], 9);
            $pdf->text($marginLeft + 530, $y, (string) $line['ragu'], 9);
            $y += 15;
        }

        $y += 14;
        if ($y > $pageHeight - 80) {
            $pdf->addPage();
            $y = 40;
        }

        $pdf->text($marginLeft, $y, 'Daftar Tamu', 12, true);
        $y += 18;
        $pdf->text($marginLeft, $y, 'Nama', 9, true);
        $pdf->text($marginLeft + 180, $y, 'Acara', 9, true);
        $pdf->text($marginLeft + 350, $y, 'Status', 9, true);
        $pdf->text($marginLeft + 450, $y, 'Hadir', 9, true);
        $pdf->text($marginLeft + 500, $y, 'Ucapan', 9, true);
        $y += 6;
        $pdf->line($marginLeft, $y, $pdf->width() - $marginLeft, $y);
        $y += 14;

        $acaraName = fn ($id) => optional($acaras->firstWhere('id', $id))->nama_acara ?? 'Umum';

        foreach ($rows as $row) {
            if ($y > $pageHeight - 40) {
                $pdf->addPage();
                $y = 40;
                $pdf->text($marginLeft, $y, 'Nama', 9, true);
                $pdf->text($marginLeft + 180, $y, 'Acara', 9, true);
                $pdf->text($marginLeft + 350, $y, 'Status', 9, true);
                $pdf->text($marginLeft + 450, $y, 'Hadir', 9, true);
                $pdf->text($marginLeft + 500, $y, 'Ucapan', 9, true);
                $y += 20;
            }

            $pdf->text($marginLeft, $y, $cut($row->tamu->nama ?? 'Tamu', 32), 9);
            $pdf->text($marginLeft + 180, $y, $cut($acaraName($row->acara_id), 28), 9);
            $pdf->text($marginLeft + 350, $y, $this->rsvpStatusLabel($row->status), 9);
            $pdf->text($marginLeft + 450, $y, (string) (int) ($row->jumlah_hadir ?? 1), 9);
            $pdf->text($marginLeft + 500, $y, $cut($row->ucapan ?? '', 48), 9);
            $y += 14;
        }

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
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

    public function approveUcapan(int $id): void
    {
        $this->authorizeInvitationState();
        $ucapan = KelolaUndanganUcapan::where('data_id', $this->dataId)->findOrFail($id);
        $ucapan->is_approved = true;
        $ucapan->save();
        session()->flash('message', 'Ucapan berhasil ditampilkan di undangan.');
    }

    public function hideUcapan(int $id): void
    {
        $this->authorizeInvitationState();
        $ucapan = KelolaUndanganUcapan::where('data_id', $this->dataId)->findOrFail($id);
        $ucapan->is_approved = false;
        $ucapan->save();
        session()->flash('message', 'Ucapan berhasil disembunyikan dari undangan.');
    }

    public function togglePinUcapan(int $id): void
    {
        $this->authorizeInvitationState();
        $ucapan = KelolaUndanganUcapan::where('data_id', $this->dataId)->findOrFail($id);
        $ucapan->is_pinned = ! $ucapan->is_pinned;
        $ucapan->save();
        session()->flash('message', $ucapan->is_pinned ? 'Ucapan berhasil disematkan.' : 'Sematan ucapan dilepas.');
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

        $acaras = AcaraModel::where('data_id', $this->dataId)->orderBy('id')->get();

        // Hitung rekap berdasarkan ucapan terakhir per tamu agar tamu dengan
        // lebih dari satu ucapan tidak menggandakan angka.
        $rsvpLatestRows = $this->latestRsvpRows();

        $isHadir = fn ($row) => in_array(strtolower((string) $row->status), array_map('strtolower', $statusMap['Hadir']), true);
        $isTidak = fn ($row) => in_array(strtolower((string) $row->status), array_map('strtolower', $statusMap['Tidak Hadir']), true);
        $isRagu = fn ($row) => in_array(strtolower((string) $row->status), array_map('strtolower', $statusMap['Ragu']), true);

        $totalTamu = TamuModel::where('data_id', $this->dataId)->count();
        $totalHadir = $rsvpLatestRows->filter($isHadir)->count();
        $totalPaxHadir = (int) $rsvpLatestRows->filter($isHadir)->sum('jumlah_hadir');
        $totalTidakHadir = $rsvpLatestRows->filter($isTidak)->count();
        $totalAkanHadir = $rsvpLatestRows->filter($isRagu)->count();
        $totalRespon = $rsvpLatestRows->count();
        $totalBelumRespon = max(0, $totalTamu - $totalRespon);

        // Rekap terpisah per acara
        $rsvpPerAcara = $acaras->map(function ($acara) use ($rsvpLatestRows, $isHadir, $isTidak, $isRagu) {
            $rows = $rsvpLatestRows->where('acara_id', $acara->id);
            $hadirRows = $rows->filter($isHadir);

            return [
                'id' => (int) $acara->id,
                'nama' => $acara->nama_acara,
                'hadir' => $hadirRows->count(),
                'pax' => (int) $hadirRows->sum('jumlah_hadir'),
                'tidak' => $rows->filter($isTidak)->count(),
                'ragu' => $rows->filter($isRagu)->count(),
            ];
        })->values();

        $rsvpUmum = null;
        $umumRows = $rsvpLatestRows->whereNull('acara_id');
        if ($umumRows->isNotEmpty()) {
            $hadirUmum = $umumRows->filter($isHadir);
            $rsvpUmum = [
                'id' => 'umum',
                'nama' => 'Umum / Semua Acara',
                'hadir' => $hadirUmum->count(),
                'pax' => (int) $hadirUmum->sum('jumlah_hadir'),
                'tidak' => $umumRows->filter($isTidak)->count(),
                'ragu' => $umumRows->filter($isRagu)->count(),
            ];
        }

        $rsvpList = KelolaUndanganUcapan::with(['tamu', 'acara'])
            ->where('data_id', $this->dataId)
            ->when($this->rsvpFilter !== 'all', function ($q) use ($statusMap) {
                $q->whereIn('status', $statusMap[$this->rsvpFilter] ?? [$this->rsvpFilter]);
            })
            ->when($this->rsvpAcaraFilter !== 'all', function ($q) {
                if ($this->rsvpAcaraFilter === 'umum') {
                    $q->whereNull('acara_id');
                } elseif ($this->rsvpAcaraFilter === 'none') {
                    // tanpa filter
                } else {
                    $q->where('acara_id', (int) $this->rsvpAcaraFilter);
                }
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
        $ucapanList = KelolaUndanganUcapan::with(['tamu', 'acara'])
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
            ->orderByDesc('is_pinned')
            ->latest('id')
            ->paginate(8, ['*'], 'ucapanPage');

        return view('livewire.dashboard.kelola.tamu', [
            'tamu' => $tamuList,
            'rsvpList' => $rsvpList,
            'ucapanList' => $ucapanList,
            'acaras' => $acaras,
            'rsvpPerAcara' => $rsvpPerAcara,
            'rsvpUmum' => $rsvpUmum,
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
