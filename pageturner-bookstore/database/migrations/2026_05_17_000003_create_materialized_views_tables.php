<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::create('mv_bestseller_stats', function (Blueprint $table) {
            $table->unsignedBigInteger('book_id')->primary();
            $table->unsignedBigInteger('total_sold');
            $table->decimal('revenue', 14, 2)->default(0);
            $table->timestamp('period_start')->nullable();
            $table->timestamp('period_end')->nullable();
        });

        Schema::create('mv_inventory_summaries', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('total_books');
            $table->unsignedBigInteger('total_stock');
            $table->decimal('avg_price', 10, 2)->default(0);
            $table->primary(['category_id']);
        });

        Schema::create('mv_category_analytics', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id');
            $table->string('top_author')->nullable();
            $table->unsignedBigInteger('books_count');
            $table->primary(['category_id']);
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::dropIfExists('mv_category_analytics');
        Schema::dropIfExists('mv_inventory_summaries');
        Schema::dropIfExists('mv_bestseller_stats');
    }
};
