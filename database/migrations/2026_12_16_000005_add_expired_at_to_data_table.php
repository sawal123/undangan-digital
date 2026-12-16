<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('data') && ! Schema::hasColumn('data', 'expired_at')) {
            Schema::table('data', function (Blueprint $table) {
                $table->timestamp('expired_at')->nullable()->after('isActive')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('data') && Schema::hasColumn('data', 'expired_at')) {
            Schema::table('data', function (Blueprint $table) {
                $table->dropColumn('expired_at');
            });
        }
    }
};
