@extends('layouts.app')

@section('title', 'Dashboard - PageTurner')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Welcome back, <span class="text-indigo-600">{{ $user->name }}</span>
            </h1>
            <p class="mt-1 text-sm text-gray-600">{{ now()->format('l, F j, Y') }}</p>
        </div>
        <a href="{{ route('books.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
            Browse Books
        </a>
    </div>
@endsection

@section('content')
    @if($user->role === 'admin')
        <div class="space-y-6">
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
                    <h2 class="text-lg font-semibold text-gray-900">Recent Orders</h2>
                    <ul class="mt-4 divide-y divide-gray-100">
                        @forelse($recentOrders as $order)
                            <li class="flex items-center justify-between py-3 text-sm">
                                <div>
                                    <p class="font-semibold text-gray-900">Order #{{ $order->id }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                                </div>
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

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900">Admin Actions</h3>
                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-indigo-700">Open Admin Tools</a>
                    <a href="{{ route('admin.orders.index') }}" class="rounded-lg bg-rose-600 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-rose-700">Manage Orders</a>
                    <a href="{{ route('admin.audits.index') }}" class="rounded-lg bg-gray-800 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-gray-900">View Audit Logs</a>
                </div>
            </div>
        </div>
    @endif

    @if($user->role === 'customer')
        <div class="space-y-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-indigo-100 bg-gradient-to-br from-indigo-500 to-indigo-600 p-5 text-white shadow-sm">
                    <p class="text-sm font-medium text-indigo-100">My Total Orders</p>
                    <p class="mt-2 text-3xl font-bold">{{ $totalOrders }}</p>
                </div>
                <div class="rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-500 to-emerald-600 p-5 text-white shadow-sm">
                    <p class="text-sm font-medium text-emerald-100">Email Status</p>
                    <p class="mt-2 text-xl font-bold">{{ $user->email_verified_at ? 'Verified' : 'Not Verified' }}</p>
                </div>
                <div class="rounded-xl border border-sky-100 bg-gradient-to-br from-sky-500 to-blue-600 p-5 text-white shadow-sm">
                    <p class="text-sm font-medium text-sky-100">2FA Security</p>
                    <p class="mt-2 text-xl font-bold">{{ $user->two_factor_enabled ? 'Enabled' : 'Disabled' }}</p>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Your Recent Orders</h2>
                    <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">View all</a>
                </div>
                <ul class="mt-4 divide-y divide-gray-100">
                    @forelse($recentOrders as $order)
                        <li class="flex items-center justify-between py-3 text-sm">
                            <div>
                                <p class="font-semibold text-gray-900">Order #{{ $order->id }}</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y') }}</p>
                            </div>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold
                                @if($order->status === 'pending') bg-amber-100 text-amber-700
                                @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                                @elseif($order->status === 'completed') bg-emerald-100 text-emerald-700
                                @else bg-gray-100 text-gray-700
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </li>
                    @empty
                        <li class="py-6 text-sm text-gray-500">No orders yet. Start shopping to see activity here.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <a href="{{ route('books.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-indigo-700">Browse Books</a>
                    <a href="{{ route('cart.index') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-emerald-700">View Cart</a>
                    <a href="{{ route('orders.index') }}" class="rounded-lg bg-slate-700 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-slate-800">My Orders</a>
                </div>
            </div>
        </div>
    @endif

@endsection