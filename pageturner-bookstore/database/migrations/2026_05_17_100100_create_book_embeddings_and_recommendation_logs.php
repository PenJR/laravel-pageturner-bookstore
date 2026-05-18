<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('book_embeddings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->json('embedding_vector');
            $table->timestamps();
            $table->index('book_id');
        });

        Schema::create('ai_recommendation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('query');
            $table->json('results');
            $table->string('provider_used')->nullable();
            $table->decimal('confidence', 5, 3)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ai_recommendation_logs');
        Schema::dropIfExists('book_embeddings');
    }
};
