<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invitation_visits')) {
            return;
        }

        Schema::create('invitation_visits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_id');
            $table->foreign('data_id')->references('id')->on('data')->cascadeOnDelete();
            $table->unsignedBigInteger('tamu_id')->nullable();
            $table->foreign('tamu_id')->references('id')->on('tamus')->nullOnDelete();
            $table->string('kode')->nullable();
            $table->string('visitor_hash', 64);
            $table->date('visit_date');
            $table->unsignedInteger('views')->default(1);
            $table->string('referrer', 500)->nullable();
            $table->string('referrer_source', 50)->default('direct');
            $table->string('device', 20)->default('desktop');
            $table->timestamps();

            $table->unique(['data_id', 'visitor_hash', 'visit_date'], 'invitation_visits_unique_daily');
            $table->index(['data_id', 'visit_date']);
            $table->index(['data_id', 'tamu_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_visits');
    }
};
