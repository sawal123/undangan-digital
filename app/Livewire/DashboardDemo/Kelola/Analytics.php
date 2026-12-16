<?php

namespace App\Livewire\DashboardDemo\Kelola;

use App\Livewire\DashboardDemo\Kelola\Concerns\LoadsOwnedInvitation;
use App\Services\InvitationAnalyticsService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Analytics extends Component
{
    use LoadsOwnedInvitation;

    #[Locked]
    public int $dataId;

    public function mount(string $id): void
    {
        $this->dataId = $this->ownedInvitationByUid($id)->id;
    }

    public function render(): View
    {
        $this->authorizeInvitationState();
        Carbon::setLocale('id');

        $data = $this->ownedInvitationById($this->dataId, ['eventType', 'theme']);
        $service = app(InvitationAnalyticsService::class);

        $summary = $service->summary($data, 30);
        $dailySeries = $service->dailySeries($data, 30);
        $referrers = $service->referrerBreakdown($data, 30);
        $devices = $service->deviceBreakdown($data, 30);
        $contributors = $service->topContributors($data, 10);

        $maxViews = max(1, collect($dailySeries)->max('views') ?: 1);

        return view('livewire.dashboard.kelola.analytics', [
            'data' => $data,
            'summary' => $summary,
            'dailySeries' => $dailySeries,
            'maxViews' => $maxViews,
            'referrers' => $referrers,
            'devices' => $devices,
            'contributors' => $contributors,
        ])->layout('components.layouts.user-new', [
            'headerTitle' => 'Analytics Undangan',
        ]);
    }
}
