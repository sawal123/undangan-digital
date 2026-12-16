<?php

namespace App\Livewire\DashboardDemo\Kelola;

use App\Livewire\DashboardDemo\Kelola\Concerns\LoadsOwnedInvitation;
use App\Models\KelolaUndangan\Streaming as KelolaUndanganStreaming;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Streaming extends Component
{
    use LoadsOwnedInvitation;

    #[Locked]
    public int $dataId;

    public $link = null;

    public $isActive = false;

    public $fiturStreaming;

    public function updateFiturStreaming(bool $isActive): void
    {
        $this->authorizeInvitationState();

        KelolaUndanganStreaming::updateOrCreate(
            ['data_id' => $this->dataId],
            ['isActive' => $isActive]
        );

        $this->fiturStreaming = $isActive;
    }

    public function mount(string $id)
    {
        $data = $this->ownedInvitationByUid($id, ['eventType']);
        if ($data->eventType?->key === 'birthday') {
            return redirect()->route('dashboard.undangan.kelola', ['id' => $data->uid]);
        }
        $this->dataId = $data->id;
        $this->fiturStreaming = KelolaUndanganStreaming::where('data_id', $this->dataId)->value('isActive') ?? false;
        $streaming = KelolaUndanganStreaming::where('data_id', $this->dataId)->first();
        if ($streaming) {
            $this->link = $streaming->link;
        }
    }

    public function save(): void
    {
        $this->authorizeInvitationState();

        // Validate streaming link with Laravel validation
        $this->validate([
            'link' => [
                'nullable',
                'url:http,https',
                'max:2048',
            ],
        ], [
            'link.url' => 'URL streaming harus menggunakan protocol http atau https.',
            'link.max' => 'URL streaming terlalu panjang (maksimal 2048 karakter).',
        ]);

        try {
            KelolaUndanganStreaming::updateOrCreate(
                ['data_id' => $this->dataId],
                ['link' => $this->link]
            );
            session()->flash('message', 'Link streaming berhasil disimpan.');
        } catch (\Throwable $e) {
            report($e);
            session()->flash('error', 'Terjadi kesalahan saat menyimpan streaming.');
        }
    }

    public function render(): View
    {
        $this->authorizeInvitationState();

        return view('livewire.dashboard.kelola.streaming')->layout('components.layouts.user-new', [
            'headerTitle' => 'Kelola Streaming',
        ]);
    }
}
