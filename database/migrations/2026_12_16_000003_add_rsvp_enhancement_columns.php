<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ucapans')) {
            Schema::table('ucapans', function (Blueprint $table) {
                if (! Schema::hasColumn('ucapans', 'acara_id')) {
                    $table->unsignedBigInteger('acara_id')->nullable()->after('status')->index();
                }
                if (! Schema::hasColumn('ucapans', 'is_approved')) {
                    $table->boolean('is_approved')->default(true)->after('acara_id');
                }
                if (! Schema::hasColumn('ucapans', 'is_pinned')) {
                    $table->boolean('is_pinned')->default(false)->after('is_approved');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ucapans')) {
            Schema::table('ucapans', function (Blueprint $table) {
                $columns = [];
                if (Schema::hasColumn('ucapans', 'is_pinned')) $columns[] = 'is_pinned';
                if (Schema::hasColumn('ucapans', 'is_approved')) $columns[] = 'is_approved';
                if (Schema::hasColumn('ucapans', 'acara_id')) $columns[] = 'acara_id';
                if (! empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
