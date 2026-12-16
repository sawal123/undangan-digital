<?php

namespace App\Livewire\DashboardDemo\Kelola;

use App\Livewire\DashboardDemo\Kelola\Concerns\LoadsOwnedInvitation;
use App\Models\KelolaUndangan\Acara as KelolaUndanganAcara;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class Acara extends Component
{
    use LoadsOwnedInvitation;
    use WithPagination;

    #[Locked]
    public int $dataId;

    public string $invitationUid = '';

    public string $acara = '';

    public string $vanue = '';

    public string $alamat = '';

    public string $date = '';

    public string $start = '';

    public string $end = '';

    public bool $selesai = false;

    private const DEFAULT_TIMEZONE = 'WIB';

    public string $zona = self::DEFAULT_TIMEZONE;

    public string $maps = '';

    public ?int $selectedAcaraId = null;

    protected array $rules = [
        'acara' => 'required|string|max:255',
        'vanue' => 'required|string|max:255',
        'alamat' => 'required|string|max:255',
        'date' => 'required|date_format:Y-m-d',
        'start' => 'required|date_format:H:i',
        'zona' => 'nullable|string|max:255',
        'maps' => 'nullable|string|max:500',
    ];

    protected array $messages = [
        'acara.required' => 'Nama acara wajib diisi.',
        'vanue.required' => 'Nama lokasi/venue wajib diisi.',
        'alamat.required' => 'Alamat lokasi wajib diisi.',
        'date.required' => 'Tanggal acara wajib diisi.',
        'date.date_format' => 'Format tanggal acara tidak valid.',
        'start.required' => 'Waktu mulai wajib diisi.',
        'start.date_format' => 'Format waktu mulai tidak valid (HH:MM).',
    ];

    public function edit(int $id): void
    {
        $this->authorizeInvitationState();
        $acara = KelolaUndanganAcara::where('data_id', $this->dataId)->findOrFail($id);

        $this->selectedAcaraId = $acara->id;
        $this->acara = $acara->nama_acara;
        $this->vanue = $acara->vanue;
        $this->alamat = $acara->alamat;
        $this->date = $acara->date;
        $this->start = $acara->jam_start;
        $this->end = $acara->jam_end;
        $this->selesai = ($acara->jam_end === 'Selesai');
        $this->zona = $acara->zona_waktu ?? self::DEFAULT_TIMEZONE;
        $this->maps = $acara->maps ?? '';
        $this->resetValidation();

        $this->dispatch('open-modal', name: 'acara-modal');
    }

    public function delete(int $id): void
    {
        $this->authorizeInvitationState();
        $acara = KelolaUndanganAcara::where('data_id', $this->dataId)->findOrFail($id);
        $acara->delete();

        session()->flash('message', 'Data acara berhasil dihapus.');
    }

    public function close(): void
    {
        $this->dispatch('close-modal', name: 'acara-modal');
        $this->resetInputFields();
    }

    public function updatedMaps(): void
    {
        $this->maps = $this->sanitizeMapsUrl($this->maps);
    }

    public function generateMapsFromAddress(): void
    {
        $queryParts = array_filter([trim($this->vanue), trim($this->alamat)]);
        if (empty($queryParts)) {
            session()->flash('error', 'Isi venue atau alamat terlebih dahulu untuk membuat link Google Maps.');
            return;
        }

        $query = urlencode(implode(', ', $queryParts));
        $this->maps = "https://www.google.com/maps/search/?api=1&query={$query}";
    }

    public function sanitizeMapsUrl(?string $url): string
    {
        if (empty($url)) {
            return '';
        }

        $url = trim($url);

        // Jika user paste kode embed iframe: <iframe src="https://..." ...></iframe>
        if (preg_match('/src=[\"\']([^\"\']+)[\"\']/', $url, $matches)) {
            $url = $matches[1];
        }

        $url = strip_tags($url);
        $url = trim($url);

        if (str_starts_with($url, 'www.')) {
            $url = 'https://' . $url;
        }

        return substr($url, 0, 500);
    }

    public function save(): void
    {
        $this->authorizeInvitationState();
        $this->maps = $this->sanitizeMapsUrl($this->maps);

        $rules = $this->rules;
        if (! $this->selesai && trim($this->end) !== '') {
            $rules['end'] = 'date_format:H:i';
        }

        $this->validate($rules, array_merge($this->messages, [
            'end.date_format' => 'Format jam selesai tidak valid (HH:MM).',
        ]));

        $jamEndValue = ($this->selesai || empty(trim($this->end))) ? 'Selesai' : trim($this->end);

        if ($this->selectedAcaraId) {
            $acara = KelolaUndanganAcara::where('data_id', $this->dataId)->findOrFail($this->selectedAcaraId);
            $acara->update([
                'nama_acara' => trim($this->acara),
                'vanue' => trim($this->vanue),
                'alamat' => trim($this->alamat),
                'date' => trim($this->date),
                'jam_start' => trim($this->start),
                'jam_end' => $jamEndValue,
                'zona_waktu' => trim($this->zona),
                'maps' => trim($this->maps),
            ]);
            session()->flash('message', 'Data acara berhasil diperbarui.');
        } else {
            KelolaUndanganAcara::create([
                'data_id' => $this->dataId,
                'nama_acara' => trim($this->acara),
                'vanue' => trim($this->vanue),
                'alamat' => trim($this->alamat),
                'date' => trim($this->date),
                'jam_start' => trim($this->start),
                'jam_end' => $jamEndValue,
                'zona_waktu' => trim($this->zona),
                'maps' => trim($this->maps),
            ]);
            session()->flash('message', 'Data acara berhasil disimpan.');
        }

        $this->resetInputFields();
        $this->dispatch('close-modal', name: 'acara-modal');
    }

    public function mount(string $id): void
    {
        $data = $this->ownedInvitationByUid($id);
        $this->dataId = $data->id;
        $this->invitationUid = $data->uid;
    }

    public function resetInputFields(): void
    {
        $this->acara = '';
        $this->vanue = '';
        $this->alamat = '';
        $this->date = '';
        $this->start = '';
        $this->end = '';
        $this->selesai = false;
        $this->zona = self::DEFAULT_TIMEZONE;
        $this->maps = '';
        $this->selectedAcaraId = null;
        $this->resetValidation();
    }

    public function render(): View
    {
        $data = $this->authorizeInvitationState(['eventType']);

        $dataAcara = KelolaUndanganAcara::where('data_id', $this->dataId)
            ->orderBy('id')
            ->paginate(12);

        return view('livewire.dashboard.kelola.acara', [
            'dataAcara' => $dataAcara,
            'invitationUid' => $this->invitationUid,
            'isBirthday' => ($data->eventType?->key === 'birthday'),
        ])->layout('components.layouts.user-new', [
            'headerTitle' => 'Kelola Acara',
        ]);
    }
}
