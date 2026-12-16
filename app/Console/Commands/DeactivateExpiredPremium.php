<?php

namespace App\Console\Commands;

use App\Models\Data;
use Illuminate\Console\Command;

class DeactivateExpiredPremium extends Command
{
    protected $signature = 'premium:deactivate-expired';

    protected $description = 'Nonaktifkan undangan yang masa aktif premiumnya sudah habis.';

    public function handle(): int
    {
        $count = Data::query()
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', now())
            ->where('isActive', true)
            ->update(['isActive' => false]);

        $this->info("Deactivated {$count} expired premium invitations.");

        return self::SUCCESS;
    }
}
