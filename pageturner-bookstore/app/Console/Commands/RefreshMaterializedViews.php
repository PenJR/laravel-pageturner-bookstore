<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RefreshMaterializedViews extends Command
{
    protected $signature = 'mv:refresh {--silent}';
    protected $description = 'Refresh materialized view tables (bestsellers, inventory summaries, category analytics)';

    public function handle()
    {
        $this->info('Refreshing mv_bestseller_stats...');
        DB::transaction(function () {
            DB::statement('TRUNCATE TABLE mv_bestseller_stats');
            DB::statement(<<<'SQL'
INSERT INTO mv_bestseller_stats (book_id, total_sold, revenue, period_start, period_end)
SELECT b.id, COALESCE(SUM(oi.quantity),0) as total_sold, COALESCE(SUM(oi.quantity * oi.price),0) as revenue, NOW() - INTERVAL 1 HOUR, NOW()
FROM books b
LEFT JOIN order_items oi ON oi.book_id = b.id
GROUP BY b.id;
SQL
            );

            DB::statement('TRUNCATE TABLE mv_inventory_summaries');
            DB::statement(<<<'SQL'
INSERT INTO mv_inventory_summaries (category_id, total_books, total_stock, avg_price)
SELECT category_id, COUNT(*) as total_books, SUM(stock_quantity) as total_stock, AVG(price) as avg_price
FROM books
GROUP BY category_id;
SQL
            );

            DB::statement('TRUNCATE TABLE mv_category_analytics');
            DB::statement(<<<'SQL'
INSERT INTO mv_category_analytics (category_id, top_author, books_count)
SELECT category_id, (
    SELECT author FROM books b2 WHERE b2.category_id = books.category_id GROUP BY author ORDER BY COUNT(*) DESC LIMIT 1
) as top_author, COUNT(*) as books_count
FROM books
GROUP BY category_id;
SQL
            );
        });

        $this->info('Materialized views refreshed.');
        return 0;
    }
}
