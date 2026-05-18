<?php

namespace App\Http\Controllers;

use App\Exports\BooksExport;
use App\Jobs\ExportBooksJob;
use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class BookExportController extends Controller
{
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:xlsx,csv,pdf',
            'columns' => 'nullable|array|min:1',
            'columns.*' => 'string',
            'fields' => 'nullable|string',
            'category' => 'nullable|exists:categories,id',
            'price_min' => 'nullable|numeric|min:0',
            'price_max' => 'nullable|numeric|min:0',
            'stock_status' => 'nullable|in:in_stock,out_of_stock',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
        ]);

        $filters = $request->only(['category', 'price_min', 'price_max', 'stock_status', 'date_from', 'date_to']);
        $columns = $this->resolveColumns($request);
        $format = $request->input('format');

        // Build query to count records
        $query = Book::query();
        $this->applyFilters($query, $filters);
        $totalRecords = $query->count();

        $fileName = 'books_export_' . now()->format('Y_m_d_H_i_s') . '.' . $format;

        // Create export log
        $logId = DB::table('export_logs')->insertGetId([
            'user_id' => Auth::id(),
            'file_name' => $fileName,
            'total_records' => $totalRecords,
            'status' => 'processing',
            'filters' => json_encode($filters),
            'columns' => json_encode($columns),
            'format' => $format,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($totalRecords > 10000) {
            // Queue the export
            \App\Jobs\ExportBooksJob::dispatch($filters, $columns, $format, $logId, $fileName)->onQueue('exports');

            if (!$request->expectsJson()) {
                return redirect()
                    ->back()
                    ->with('success', 'Export queued successfully. Log ID: ' . $logId);
            }

            return response()->json([
                'message' => 'Export queued successfully. You will be notified when ready.',
                'log_id' => $logId
            ]);
        } else {
            // Download directly
            DB::table('export_logs')->where('id', $logId)->update([
                'status' => 'completed',
                'updated_at' => now(),
            ]);

            return Excel::download(new BooksExport($filters, $columns), $fileName, $this->getWriterType($format));
        }
    }

    public function download($logId)
    {
        $log = DB::table('export_logs')->where('id', $logId)->where('user_id', Auth::id())->first();

        if (!$log || $log->status !== 'completed' || !$log->file_path) {
            return response()->json(['error' => 'Export not ready or not found'], 404);
        }

        $filePath = storage_path('app/public/' . $log->file_path);

        if (!file_exists($filePath)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        return response()->download($filePath, $log->file_name);
    }

    private function applyFilters(Builder $query, array $filters)
    {
        if (!empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }

        if (!empty($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        if (!empty($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }

        if (!empty($filters['stock_status'])) {
            if ($filters['stock_status'] === 'in_stock') {
                $query->where('stock_quantity', '>', 0);
            } elseif ($filters['stock_status'] === 'out_of_stock') {
                $query->where('stock_quantity', '=', 0);
            }
        }

        if (!empty($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }
    }

    private function resolveColumns(Request $request): array
    {
        if ($request->filled('columns') && is_array($request->input('columns'))) {
            return array_values(array_filter($request->input('columns'), fn ($value) => is_string($value) && $value !== ''));
        }

        if ($request->filled('fields')) {
            return array_values(array_filter(array_map('trim', explode(',', (string) $request->input('fields')))));
        }

        return ['id', 'title', 'author', 'isbn', 'price', 'stock_quantity', 'category_id', 'created_at'];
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
