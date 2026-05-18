<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Per-minute usage aggregates for admin analytics (optional; middleware may increment).
     */
    public function up(): void
    {
        Schema::create('api_rate_limits', function (Blueprint $table) {
            $table->id();
            $table->string('subject_key', 191);
            $table->string('tier', 32);
            $table->timestamp('window_start');
            $table->unsignedInteger('hits')->default(0);
            $table->timestamps();

            $table->unique(['subject_key', 'tier', 'window_start']);
            $table->index(['tier', 'window_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_rate_limits');
    }
};
