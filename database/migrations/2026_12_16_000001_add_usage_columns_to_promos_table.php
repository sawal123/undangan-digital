<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promos', function (Blueprint $table) {
            if (! Schema::hasColumn('promos', 'expired_at')) {
                $table->timestamp('expired_at')->nullable();
            }
            if (! Schema::hasColumn('promos', 'minimum_transaction')) {
                $table->unsignedBigInteger('minimum_transaction')->nullable();
            }
            if (! Schema::hasColumn('promos', 'usage_limit')) {
                $table->unsignedInteger('usage_limit')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('promos', function (Blueprint $table) {
            if (Schema::hasColumn('promos', 'expired_at')) {
                $table->dropColumn('expired_at');
            }
            if (Schema::hasColumn('promos', 'minimum_transaction')) {
                $table->dropColumn('minimum_transaction');
            }
            if (Schema::hasColumn('promos', 'usage_limit')) {
                $table->dropColumn('usage_limit');
            }
        });
    }
};
