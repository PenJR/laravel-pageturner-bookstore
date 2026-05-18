<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (! Schema::hasTable('ai_conversations')) {
        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        }

        if (! Schema::hasTable('ai_messages')) {
        Schema::create('ai_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('ai_conversations')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('role', ['user','assistant','system'])->default('user');
            $table->text('content');
            $table->json('response_meta')->nullable();
            $table->boolean('processed')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
        }

        if (! Schema::hasTable('ai_usage_logs')) {
        Schema::create('ai_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider');
            $table->string('operation');
            $table->json('request')->nullable();
            $table->json('response')->nullable();
            $table->decimal('cost', 14, 6)->default(0);
            $table->string('currency')->default('USD');
            $table->timestamps();
        });
        }

        if (! Schema::hasTable('ai_audit_logs')) {
        Schema::create('ai_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_message_id')->nullable()->constrained('ai_messages')->nullOnDelete();
            $table->string('action');
            $table->text('notes')->nullable();
            $table->json('context')->nullable();
            $table->timestamps();
        });
        }

        if (! Schema::hasTable('ai_embeddings')) {
            Schema::create('ai_embeddings', function (Blueprint $table) {
                $table->id();
                $table->morphs('embeddable');
                $table->json('vector');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('ai_embeddings');
        Schema::dropIfExists('ai_audit_logs');
        Schema::dropIfExists('ai_usage_logs');
        Schema::dropIfExists('ai_messages');
        Schema::dropIfExists('ai_conversations');
    }
};
