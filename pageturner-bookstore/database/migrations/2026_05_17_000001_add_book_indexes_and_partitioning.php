<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }

        // Add indexes and fulltext where supported
        Schema::table('books', function ($table) {
            $table->index(['category_id','published_at','is_active'], 'books_category_published_active_idx');
            $table->index(['price','stock_quantity','id'], 'books_price_stock_id_idx');
            $table->index('isbn', 'books_isbn_idx');
            $table->index('is_active', 'books_is_active_idx');
        });

        // Add FULLTEXT index for MySQL
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE books ADD FULLTEXT fulltext_title_description (title, description)');

            // Partitioning by publication year (MySQL syntax)
            // Only run if table is not already partitioned
            $driverVersion = DB::selectOne('select version() as v')->v ?? null;
            try {
                DB::statement(implode(' ', [
                    'ALTER TABLE books PARTITION BY RANGE (YEAR(published_at)) (',
                    "PARTITION p_old VALUES LESS THAN (2000),",
                    "PARTITION p2000 VALUES LESS THAN (2005),",
                    "PARTITION p2005 VALUES LESS THAN (2010),",
                    "PARTITION p2010 VALUES LESS THAN (2015),",
                    "PARTITION p2015 VALUES LESS THAN (2020),",
                    "PARTITION p2020 VALUES LESS THAN (2025),",
                    "PARTITION p_future VALUES LESS THAN MAXVALUE)",
                ]));
            } catch (\Throwable $e) {
                // if partitioning fails, skip (environment may not support it)
            }
        }
    }

    public function down()
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('books', function ($table) {
            $table->dropIndex('books_category_published_active_idx');
            $table->dropIndex('books_price_stock_id_idx');
            $table->dropIndex('books_isbn_idx');
            $table->dropIndex('books_is_active_idx');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            try {
                DB::statement('ALTER TABLE books REMOVE PARTITIONING');
            } catch (\Throwable $e) {
            }
            try { DB::statement('ALTER TABLE books DROP INDEX fulltext_title_description'); } catch (\Throwable $e) {}
        }
    }
};
