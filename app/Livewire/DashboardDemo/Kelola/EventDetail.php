<?php

namespace App\Livewire\DashboardDemo\Kelola;

use App\Livewire\DashboardDemo\Kelola\Concerns\LoadsOwnedInvitation;
use App\Models\KelolaUndangan\EventDetail as EventDetailModel;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Contracts\View\View;

class EventDetail extends Component
{
    use LoadsOwnedInvitation;
    use WithFileUploads;

    #[Locked]
    public $dataId;

    public $eventTypeName = 'Event';

    public $headline;

    public $host_name;

    public $speaker_name;

    public $dress_code;

    public $description;

    public $image;

    protected $rules = [
        'headline' => 'nullable|string|max:255',
        'host_name' => 'nullable|string|max:255',
        'speaker_name' => 'nullable|string|max:255',
        'dress_code' => 'nullable|string|max:255',
        'description' => 'nullable|string|max:1000',
        'image' => 'nullable',
    ];

    public function mount($id)
    {
        $data = $this->ownedInvitationByUid($id, ['eventType']);

        $this->dataId = $data->id;
        $this->eventTypeName = $data->eventType?->name ?? 'Event';
        $this->loadDetail();
    }

    public function loadDetail()
    {
        $this->authorizeInvitationState();
        $detail = EventDetailModel::where('data_id', $this->dataId)->first();

        if (! $detail) {
            return;
        }

        $this->headline = $detail->headline;
        $this->host_name = $detail->host_name;
        $this->speaker_name = $detail->speaker_name;
        $this->dress_code = $detail->dress_code;
        $this->description = $detail->description;
        $this->image = $detail->image ? asset('storage/'.$detail->image) : null;
    }

    public function save(): void
    {
        $this->authorizeInvitationState();
        $this->validate();
        if (is_object($this->image)) {
            $this->validate([
                'image' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);
        }

        $detail = EventDetailModel::where('data_id', $this->dataId)->first();
        $imagePath = is_object($this->image) ? $this->image->store('event-detail', 'public') : null;

        $data = [
            'data_id' => $this->dataId,
            'headline' => $this->headline,
            'host_name' => $this->host_name,
            'speaker_name' => $this->speaker_name,
            'dress_code' => $this->dress_code,
            'description' => $this->description,
        ];

        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        try {
            EventDetailModel::updateOrCreate(
                ['data_id' => $this->dataId],
                $data
            );
        } catch (\Throwable $e) {
            report($e);
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            session()->flash('error', 'Gagal menyimpan detail event. Silakan coba lagi.');

            return;
        }

        if ($detail && $imagePath && $detail->image && Storage::disk('public')->exists($detail->image)) {
            Storage::disk('public')->delete($detail->image);
        }

        session()->flash('message', 'Detail event berhasil disimpan.');
        $this->loadDetail();
    }

    public function render(): View
    {
        $this->authorizeInvitationState();

        return view('livewire.dashboard.kelola.event-detail')->layout('components.layouts.user-new', [
            'headerTitle' => 'Detail '.$this->eventTypeName,
        ]);
    }
}
