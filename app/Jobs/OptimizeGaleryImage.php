<?php

namespace App\Jobs;

use App\Models\KelolaUndangan\Galery;
use App\Services\ImageOptimizer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OptimizeGaleryImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public int $galeryId,
        public string $sourcePath,
    ) {
    }

    public function handle(): void
    {
        $disk = Storage::disk('public');
        $galery = Galery::find($this->galeryId);

        if (! $galery) {
            if ($disk->exists($this->sourcePath)) {
                $disk->delete($this->sourcePath);
            }

            return;
        }

        // Record sudah berganti gambar / tidak lagi memakai file sumber ini.
        if ($galery->poto !== $this->sourcePath) {
            if ($disk->exists($this->sourcePath)) {
                $disk->delete($this->sourcePath);
            }

            return;
        }

        $newPath = app(ImageOptimizer::class)->optimizeStoredPath($this->sourcePath, 'galery');

        if ($newPath && $newPath !== $this->sourcePath) {
            $galery->update(['poto' => $newPath]);

            if ($disk->exists($this->sourcePath)) {
                $disk->delete($this->sourcePath);
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::warning('OptimizeGaleryImage gagal', [
            'galery_id' => $this->galeryId,
            'source_path' => $this->sourcePath,
            'error' => $exception->getMessage(),
        ]);
    }
}
