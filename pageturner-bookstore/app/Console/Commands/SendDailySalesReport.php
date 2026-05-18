<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class SendDailySalesReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:generate-daily {--date=yesterday}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily sales report to admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $date = $this->option('date') === 'yesterday' ? now()->yesterday() : now()->createFromFormat('Y-m-d', $this->option('date'));

        $query = Order::where('status', 'completed')
            ->whereDate('created_at', $date);

        $totalSales = $query->count();
        $totalRevenue = $query->sum('total_amount');
        $totalTaxes = $totalRevenue * 0.1; // Assuming 10% tax

        $data = [
            ['Date', 'Total Sales', 'Total Revenue', 'Total Taxes', 'Net Revenue'],
            [$date->format('Y-m-d'), $totalSales, '$' . number_format($totalRevenue, 2), '$' . number_format($totalTaxes, 2), '$' . number_format($totalRevenue - $totalTaxes, 2)],
        ];

        $fileName = 'daily_sales_report_' . $date->format('Y_m_d') . '.xlsx';
        $filePath = storage_path('app/' . $fileName);

        Excel::store(new class($data) implements \Maatwebsite\Excel\Concerns\FromArray {
            private $data;
            public function __construct($data) { $this->data = $data; }
            public function array(): array { return $this->data; }
        }, $fileName, 'local');

        // Send email to admin
        Mail::raw("Daily Sales Report for {$date->format('Y-m-d')}\n\nTotal Sales: {$totalSales}\nTotal Revenue: \${$totalRevenue}\nTotal Taxes: \${$totalTaxes}\nNet Revenue: \$" . ($totalRevenue - $totalTaxes), function ($message) use ($filePath, $fileName) {
            $message->to('admin@example.com') // Replace with actual admin email
                    ->subject('Daily Sales Report')
                    ->attach($filePath, ['as' => $fileName]);
        });

        $this->info('Daily sales report sent successfully.');
    }
}
