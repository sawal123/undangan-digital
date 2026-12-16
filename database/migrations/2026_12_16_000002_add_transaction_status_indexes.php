<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            // Lengkapi ENUM agar status SETTLEMENT (Midtrans) dan PARTIAL_REFUND dapat tersimpan.
            DB::statement("ALTER TABLE transactions MODIFY payment_status ENUM('SUCCESS','SETTLEMENT','PENDING','CANCEL','FAILED','EXPIRED','CHALLENGE','REFUND','PARTIAL_REFUND') NOT NULL DEFAULT 'PENDING'");
        }

        $hasStatusCreatedAt = $this->hasIndex('transactions', 'transactions_payment_status_created_at_index');
        $hasCreatedAt = $this->hasIndex('transactions', 'transactions_created_at_index');

        Schema::table('transactions', function (Blueprint $table) use ($hasStatusCreatedAt, $hasCreatedAt) {
            if (! $hasStatusCreatedAt) {
                $table->index(['payment_status', 'created_at'], 'transactions_payment_status_created_at_index');
            }
            if (! $hasCreatedAt) {
                $table->index('created_at', 'transactions_created_at_index');
            }
        });
    }

    public function down(): void
    {
        if ($this->hasIndex('transactions', 'transactions_payment_status_created_at_index')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropIndex('transactions_payment_status_created_at_index');
            });
        }
        if ($this->hasIndex('transactions', 'transactions_created_at_index')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropIndex('transactions_created_at_index');
            });
        }

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE transactions MODIFY payment_status ENUM('SUCCESS','PENDING','CANCEL','FAILED','EXPIRED','CHALLENGE','REFUND') NOT NULL DEFAULT 'PENDING'");
        }
    }

    private function hasIndex(string $table, string $index): bool
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            return DB::selectOne("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$index]) !== null;
        }

        if ($driver === 'sqlite') {
            return collect(DB::select("PRAGMA index_list('{$table}')"))
                ->contains(fn ($row) => ($row->name ?? null) === $index);
        }

        return false;
    }
};
