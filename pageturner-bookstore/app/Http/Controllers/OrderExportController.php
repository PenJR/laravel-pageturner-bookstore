<?php

namespace App\Http\Controllers;

use App\Exports\OrdersExport;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class OrderExportController extends Controller
{
    public function adminExport(Request $request)
    {
        $request->validate([
            'format' => 'required|in:xlsx,csv,pdf',
            'columns' => 'required|array|min:1',
            'columns.*' => 'string',
            'status' => 'nullable|in:pending,processing,completed,cancelled',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'customer' => 'nullable|exists:users,id',
        ]);

        $filters = $request->only(['status', 'date_from', 'date_to', 'customer']);
        $columns = $request->input('columns');
        $format = $request->input('format');

        $fileName = 'orders_export_' . now()->format('Y_m_d_H_i_s') . '.' . $format;

        return Excel::download(new OrdersExport($filters, $columns), $fileName, $this->getWriterType($format));
    }

    public function customerExport(Request $request)
    {
        $request->validate([
            'format' => 'required|in:xlsx,csv,pdf',
        ]);

        $userId = Auth::id();
        $filters = ['customer' => $userId];
        $columns = ['id', 'book_titles', 'total_amount', 'status', 'created_at'];
        $format = $request->input('format');

        $fileName = 'my_orders_' . now()->format('Y_m_d_H_i_s') . '.' . $format;

        return Excel::download(new OrdersExport($filters, $columns), $fileName, $this->getWriterType($format));
    }

    public function financialExport(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
        ]);

        $dateFrom = $request->input('date_from', now()->startOfMonth());
        $dateTo = $request->input('date_to', now()->endOfMonth());

        $query = Order::where('status', 'completed')
            ->whereBetween('created_at', [$dateFrom, $dateTo]);

        $totalSales = $query->count();
        $totalRevenue = $query->sum('total_amount');
        $totalTaxes = $totalRevenue * 0.1; // Assuming 10% tax

        $data = [
            ['Metric', 'Value'],
            ['Total Sales', $totalSales],
            ['Total Revenue', '$' . number_format($totalRevenue, 2)],
            ['Total Taxes (10%)', '$' . number_format($totalTaxes, 2)],
            ['Net Revenue', '$' . number_format($totalRevenue - $totalTaxes, 2)],
        ];

        $fileName = 'financial_report_' . now()->format('Y_m_d') . '.xlsx';

        return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromArray {
            private $data;
            public function __construct($data) { $this->data = $data; }
            public function array(): array { return $this->data; }
        }, $fileName);
    }

    private function getWriterType($format)
    {
        switch ($format) {
            case 'xlsx':
                return \Maatwebsite\Excel\Excel::XLSX;
            case 'csv':
                return \Maatwebsite\Excel\Excel::CSV;
            case 'pdf':
                return \Maatwebsite\Excel\Excel::DOMPDF;
            default:
                return \Maatwebsite\Excel\Excel::XLSX;
        }
    }
}
