<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backup_monitoring', function (Blueprint $table) {
            $table->id();
            $table->string('backup_name');
            $table->timestamp('checked_at');
            $table->boolean('healthy')->default(false);
            $table->unsignedInteger('newest_backup_age_hours')->nullable();
            $table->unsignedBigInteger('total_size_bytes')->nullable();
            $table->json('details')->nullable();
            $table->timestamps();

            $table->index(['backup_name', 'checked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_monitoring');
    }
};
