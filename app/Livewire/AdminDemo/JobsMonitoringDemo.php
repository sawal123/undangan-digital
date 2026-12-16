<?php

namespace App\Livewire\AdminDemo;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;

class JobsMonitoringDemo extends Component
{
    use WithPagination;

    public string $search = '';

    public string $queueFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedQueueFilter(): void
    {
        $this->resetPage();
    }

    public function retryJob(string $uuid): void
    {
        Artisan::call('queue:retry', ['id' => [$uuid]]);
        session()->flash('message', 'Job berhasil dijadwalkan ulang untuk diproses.');
    }

    public function retryAll(): void
    {
        Artisan::call('queue:retry', ['id' => ['all']]);
        session()->flash('message', 'Semua job gagal dijadwalkan ulang untuk diproses.');
    }

    public function forgetJob(string $uuid): void
    {
        Artisan::call('queue:forget', ['id' => $uuid]);
        session()->flash('message', 'Job gagal berhasil dihapus.');
    }

    public function flushAll(): void
    {
        Artisan::call('queue:flush');
        session()->flash('message', 'Semua job gagal berhasil dibersihkan.');
    }

    public function render()
    {
        $failedJobs = new LengthAwarePaginator([], 0, 10);
        $totalFailed = 0;
        $pendingJobs = 0;
        $queues = collect();

        if (Schema::hasTable('failed_jobs')) {
            $base = DB::table('failed_jobs');
            $totalFailed = (clone $base)->count();

            $queues = (clone $base)
                ->select('queue')
                ->distinct()
                ->pluck('queue')
                ->filter()
                ->values();

            $failedJobs = $base
                ->when(! empty(trim($this->search)), function ($query) {
                    $term = '%' . trim($this->search) . '%';
                    $query->where(function ($sub) use ($term) {
                        $sub->where('uuid', 'like', $term)
                            ->orWhere('queue', 'like', $term)
                            ->orWhere('exception', 'like', $term);
                    });
                })
                ->when($this->queueFilter !== '', fn ($query) => $query->where('queue', $this->queueFilter))
                ->orderByDesc('failed_at')
                ->paginate(10);
        }

        if (Schema::hasTable('jobs')) {
            $pendingJobs = DB::table('jobs')->count();
        }

        return view('livewire.admin-demo.jobs-monitoring-demo', [
            'failedJobs' => $failedJobs,
            'totalFailed' => $totalFailed,
            'pendingJobs' => $pendingJobs,
            'queues' => $queues,
        ])->layout('components.layouts.admin-new');
    }
}
