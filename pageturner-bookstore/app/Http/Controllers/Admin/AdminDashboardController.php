<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();

        $recentOrders = Order::latest()->take(5)->get();
        $recentReviews = Review::latest()->take(5)->get();

        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $categories = Category::orderBy('name')->get(['id', 'name']);

        $recentImportLogs = DB::table('import_logs')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentExportLogs = DB::table('export_logs')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $failedJobsCount = DB::table('failed_jobs')->count();
        $pendingJobsCount = DB::table('jobs')->count();

        $scheduledTasks = DB::table('scheduled_tasks')
            ->orderBy('task_key')
            ->get();

        $apiHitsLastHour = DB::table('api_rate_limits')
            ->where('window_start', '>=', now()->subHour()->toDateTimeString())
            ->sum('hits');

        $lastBackupLog = DB::table('backup_logs')
            ->orderByDesc('created_at')
            ->first();

        $lastBackupMonitor = DB::table('backup_monitoring')
            ->orderByDesc('checked_at')
            ->first();

        $auditsToday = DB::table('audits')
            ->whereDate('created_at', today())
            ->count();

        $importTotals = DB::table('import_logs')
            ->selectRaw('COALESCE(SUM(success_rows),0) as success_sum, COALESCE(SUM(failed_rows),0) as failed_sum')
            ->first();
        $importSuccessRate = 0;
        if ($importTotals && ((int) $importTotals->success_sum + (int) $importTotals->failed_sum) > 0) {
            $importSuccessRate = round(
                100 * (int) $importTotals->success_sum / max(1, (int) $importTotals->success_sum + (int) $importTotals->failed_sum),
                1
            );
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalBooks',
            'totalCategories',
            'totalOrders',
            'recentOrders',
            'recentReviews',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'categories',
            'recentImportLogs',
            'recentExportLogs',
            'failedJobsCount',
            'pendingJobsCount',
            'scheduledTasks',
            'apiHitsLastHour',
            'lastBackupLog',
            'lastBackupMonitor',
            'auditsToday',
            'importSuccessRate'
        ));
    }
}
