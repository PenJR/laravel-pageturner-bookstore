@extends('layouts.app')

@section('title', 'Admin Dashboard - PageTurner')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-gray-600">Monitor activity, manage catalog data, and run imports/exports.</p>
        </div>
        <a href="{{ route('admin.books.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
            + Add Book
        </a>
    </div>
@endsection

@section('content')
    @php
        $orderTotal = max((int) $totalOrders, 1);
        $pendingPct = min(100, (int) round(($pendingOrders / $orderTotal) * 100));
        $processingPct = min(100, (int) round(($processingOrders / $orderTotal) * 100));
        $completedPct = min(100, (int) round(($completedOrders / $orderTotal) * 100));
    @endphp

    <div class="space-y-6">
        <div class="rounded-xl border border-indigo-100 bg-indigo-50/70 p-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-indigo-900">
                    Overview updated for <span class="font-semibold">{{ now()->format('M d, Y h:i A') }}</span>
                </p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.books.create') }}" class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-sm ring-1 ring-indigo-100 transition hover:bg-indigo-100">Add Book</a>
                    <a href="{{ route('admin.orders.index') }}" class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-sm ring-1 ring-indigo-100 transition hover:bg-indigo-100">Manage Orders</a>
                    <a href="{{ route('admin.audits.index') }}" class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-sm ring-1 ring-indigo-100 transition hover:bg-indigo-100">View Audits</a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-indigo-100 bg-gradient-to-br from-indigo-500 to-indigo-600 p-5 text-white shadow-sm">
                <p class="text-sm font-medium text-indigo-100">Total Users</p>
                <p class="mt-2 text-3xl font-bold">{{ $totalUsers }}</p>
            </div>
            <div class="rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-500 to-emerald-600 p-5 text-white shadow-sm">
                <p class="text-sm font-medium text-emerald-100">Total Books</p>
                <p class="mt-2 text-3xl font-bold">{{ $totalBooks }}</p>
            </div>
            <div class="rounded-xl border border-amber-100 bg-gradient-to-br from-amber-500 to-orange-500 p-5 text-white shadow-sm">
                <p class="text-sm font-medium text-amber-100">Total Categories</p>
                <p class="mt-2 text-3xl font-bold">{{ $totalCategories }}</p>
            </div>
            <div class="rounded-xl border border-rose-100 bg-gradient-to-br from-rose-500 to-red-500 p-5 text-white shadow-sm">
                <p class="text-sm font-medium text-rose-100">Total Orders</p>
                <p class="mt-2 text-3xl font-bold">{{ $totalOrders }}</p>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Order Pipeline</h2>
                <span class="text-xs font-medium text-gray-500">Based on {{ $totalOrders }} total orders</span>
            </div>
            <div class="space-y-3">
                <div>
                    <div class="mb-1 flex items-center justify-between text-xs font-medium text-gray-600">
                        <span>Pending</span>
                        <span>{{ $pendingOrders }} ({{ $pendingPct }}%)</span>
                    </div>
                    <div class="h-2 rounded-full bg-gray-100">
                        <div class="h-2 rounded-full bg-amber-500" style="width: {{ $pendingPct }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-1 flex items-center justify-between text-xs font-medium text-gray-600">
                        <span>Processing</span>
                        <span>{{ $processingOrders }} ({{ $processingPct }}%)</span>
                    </div>
                    <div class="h-2 rounded-full bg-gray-100">
                        <div class="h-2 rounded-full bg-blue-500" style="width: {{ $processingPct }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-1 flex items-center justify-between text-xs font-medium text-gray-600">
                        <span>Completed</span>
                        <span>{{ $completedOrders }} ({{ $completedPct }}%)</span>
                    </div>
                    <div class="h-2 rounded-full bg-gray-100">
                        <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $completedPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Pending Orders</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $pendingOrders }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Processing Orders</p>
                <p class="mt-1 text-2xl font-bold text-blue-600">{{ $processingOrders }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Completed Orders</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $completedOrders }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Book Import</h2>
                <p class="mt-1 text-sm text-gray-600">Upload CSV/XLSX and queue bulk catalog import.</p>

                <form action="{{ route('admin.books.import') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">File</label>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" required class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Duplicate Handling</label>
                        <select name="duplicate_mode" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                            <option value="update">Update existing by ISBN</option>
                            <option value="skip">Skip duplicates</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">Start Import</button>
                        <a href="{{ route('admin.books.import.template') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">Download Template</a>
                    </div>
                </form>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Book Export</h2>
                <p class="mt-1 text-sm text-gray-600">Generate filtered exports in XLSX, CSV, or PDF format.</p>

                <form action="{{ route('admin.books.export') }}" method="POST" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Format</label>
                        <select name="format" required class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                            <option value="xlsx">XLSX</option>
                            <option value="csv">CSV</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Category</label>
                        <select name="category" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                            <option value="">All categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Min Price</label>
                        <input type="number" step="0.01" min="0" name="price_min" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Max Price</label>
                        <input type="number" step="0.01" min="0" name="price_max" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Stock Status</label>
                        <select name="stock_status" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                            <option value="">Any</option>
                            <option value="in_stock">In stock</option>
                            <option value="out_of_stock">Out of stock</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Fields</label>
                        <input type="text" name="fields" placeholder="id,title,isbn,price,stock_quantity" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Date From</label>
                        <input type="date" name="date_from" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Date To</label>
                        <input type="date" name="date_to" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">Start Export</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Operations &amp; platform</h2>
                <span class="text-xs font-medium text-gray-500">Queues, backups, API usage</span>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Queue jobs pending</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $pendingJobsCount }}</p>
                </div>
                <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Failed jobs</p>
                    <p class="mt-1 text-2xl font-bold text-rose-600">{{ $failedJobsCount }}</p>
                </div>
                <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">API hits (last hour)</p>
                    <p class="mt-1 text-2xl font-bold text-indigo-600">{{ (int) $apiHitsLastHour }}</p>
                </div>
                <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Audits today</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $auditsToday }}</p>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div class="rounded-lg border border-emerald-100 bg-emerald-50/60 p-4">
                    <p class="text-xs font-semibold text-emerald-800">Import success rate (all logs)</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $importSuccessRate }}%</p>
                </div>
                <div class="rounded-lg border border-slate-100 bg-slate-50 p-4">
                    <p class="text-xs font-semibold text-slate-700">Last backup run</p>
                    @if($lastBackupLog)
                        <p class="mt-1 text-sm font-medium text-slate-900">{{ ucfirst($lastBackupLog->status) }} · {{ \Illuminate\Support\Carbon::parse($lastBackupLog->created_at)->diffForHumans() }}</p>
                        <p class="mt-1 text-xs text-slate-600">{{ $lastBackupLog->type }} backup</p>
                    @else
                        <p class="mt-1 text-sm text-slate-600">No backup runs recorded yet.</p>
                    @endif
                </div>
                <div class="rounded-lg border border-sky-100 bg-sky-50/60 p-4">
                    <p class="text-xs font-semibold text-sky-800">Backup monitoring</p>
                    @if($lastBackupMonitor)
                        <p class="mt-1 text-sm font-medium text-sky-900">{{ $lastBackupMonitor->healthy ? 'Healthy' : 'Needs attention' }} · {{ \Illuminate\Support\Carbon::parse($lastBackupMonitor->checked_at)->diffForHumans() }}</p>
                    @else
                        <p class="mt-1 text-sm text-sky-800">No monitor snapshots yet (runs after manual backup or scheduled monitor).</p>
                    @endif
                </div>
            </div>
            @if($scheduledTasks->isNotEmpty())
                <div class="mt-6">
                    <p class="text-sm font-semibold text-gray-900">Scheduled task telemetry</p>
                    <div class="mt-2 max-h-48 overflow-y-auto rounded-lg border border-gray-100">
                        <table class="min-w-full divide-y divide-gray-100 text-left text-xs">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-3 py-2 font-medium">Task</th>
                                    <th class="px-3 py-2 font-medium">Last status</th>
                                    <th class="px-3 py-2 font-medium">Finished</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white text-gray-700">
                                @foreach($scheduledTasks as $task)
                                    <tr>
                                        <td class="px-3 py-2 font-mono text-[11px]">{{ $task->task_key }}</td>
                                        <td class="px-3 py-2">{{ $task->last_status ?? '—' }}</td>
                                        <td class="px-3 py-2">{{ $task->last_finished_at ? \Illuminate\Support\Carbon::parse($task->last_finished_at)->diffForHumans() : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Recent Orders</h2>
                <ul class="mt-4 divide-y divide-gray-100">
                    @forelse($recentOrders as $order)
                        <li class="flex items-center justify-between py-3 text-sm">
                            <span class="font-medium text-gray-700">Order #{{ $order->id }}</span>
                            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">{{ ucfirst($order->status) }}</span>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-gray-500">No recent orders.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Recent Reviews</h2>
                <ul class="mt-4 divide-y divide-gray-100">
                    @forelse($recentReviews as $review)
                        <li class="py-3 text-sm text-gray-700">
                            <span class="font-semibold text-amber-500">{{ $review->rating }}★</span>
                            <span class="ml-2">{{ Str::limit($review->comment, 60) }}</span>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-gray-500">No recent reviews.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Recent Import Logs</h2>
                <ul class="mt-4 divide-y divide-gray-100">
                    @forelse($recentImportLogs as $log)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <span class="truncate text-gray-700">{{ $log->file_name }}</span>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $log->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : ($log->status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ ucfirst($log->status) }}
                            </span>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-gray-500">No import logs yet.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Recent Export Logs</h2>
                <ul class="mt-4 divide-y divide-gray-100">
                    @forelse($recentExportLogs as $log)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <span class="truncate text-gray-700">{{ $log->file_name }}</span>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $log->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : ($log->status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                                @if($log->status === 'completed' && $log->file_path)
                                    <a href="{{ route('admin.books.export.download', $log->id) }}" class="rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                                        Download
                                    </a>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-gray-500">No export logs yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection