<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CleanupTempFiles extends Command
{
    protected $signature = 'storage:cleanup-temp {--hours=24 : Hapus file sementara yang lebih tua dari N jam}';

    protected $description = 'Bersihkan file temporary (upload Livewire) yang sudah kedaluwarsa.';

    public function handle(): int
    {
        $hours = max(1, (int) $this->option('hours'));
        $cutoff = now()->subHours($hours)->getTimestamp();

        $directories = array_unique([
            storage_path('app/livewire-tmp'),
            storage_path('app/private/livewire-tmp'),
            storage_path('app/public/livewire-tmp'),
        ]);

        $deleted = 0;

        foreach ($directories as $directory) {
            if (! is_dir($directory)) {
                continue;
            }

            foreach (File::allFiles($directory) as $file) {
                if ($file->getMTime() < $cutoff) {
                    @unlink($file->getPathname());
                    $deleted++;
                }
            }
        }

        $this->info("Deleted {$deleted} temporary files older than {$hours} hours.");

        return self::SUCCESS;
    }
}
