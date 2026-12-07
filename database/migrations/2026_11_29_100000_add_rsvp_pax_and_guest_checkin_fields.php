<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('ucapans')) {
            Schema::table('ucapans', function (Blueprint $table) {
                if (!Schema::hasColumn('ucapans', 'jumlah_hadir')) {
                    $table->unsignedTinyInteger('jumlah_hadir')->default(1)->after('status');
                }
            });
        }

        if (Schema::hasTable('tamus')) {
            Schema::table('tamus', function (Blueprint $table) {
                if (!Schema::hasColumn('tamus', 'sesi')) {
                    $table->string('sesi', 50)->nullable()->after('nomor');
                }
                if (!Schema::hasColumn('tamus', 'waktu_kehadiran')) {
                    $table->timestamp('waktu_kehadiran')->nullable()->after('sesi');
                }
                if (!Schema::hasColumn('tamus', 'check_in_by')) {
                    $table->string('check_in_by', 100)->nullable()->after('waktu_kehadiran');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('ucapans')) {
            Schema::table('ucapans', function (Blueprint $table) {
                if (Schema::hasColumn('ucapans', 'jumlah_hadir')) {
                    $table->dropColumn('jumlah_hadir');
                }
            });
        }

        if (Schema::hasTable('tamus')) {
            Schema::table('tamus', function (Blueprint $table) {
                $columns = [];
                if (Schema::hasColumn('tamus', 'check_in_by')) $columns[] = 'check_in_by';
                if (Schema::hasColumn('tamus', 'waktu_kehadiran')) $columns[] = 'waktu_kehadiran';
                if (Schema::hasColumn('tamus', 'sesi')) $columns[] = 'sesi';
                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
