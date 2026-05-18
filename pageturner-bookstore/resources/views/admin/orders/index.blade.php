@extends('layouts.app')

@section('title', 'Manage Orders - PageTurner')

@section('content')
<h1 class="text-2xl font-bold mb-6">Manage Orders</h1>

<div class="bg-white p-6 rounded shadow mb-6">
    <h2 class="text-xl font-semibold mb-4">Order Exports</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <form action="{{ route('admin.orders.export') }}" method="POST" class="border rounded p-4">
            @csrf
            <h3 class="font-semibold mb-3">Export Orders</h3>
            <div class="grid grid-cols-1 gap-3">
                <div>
                    <label class="block text-sm text-gray-700 mb-1">Format</label>
                    <select name="format" class="border rounded px-3 py-2 w-full" required>
                        <option value="xlsx">Excel (XLSX)</option>
                        <option value="csv">CSV</option>
                        <option value="pdf">PDF</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-700 mb-1">Status</label>
                    <select name="status" class="border rounded px-3 py-2 w-full">
                        <option value="">Any</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Date From</label>
                        <input type="date" name="date_from" class="border rounded px-3 py-2 w-full">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Date To</label>
                        <input type="date" name="date_to" class="border rounded px-3 py-2 w-full">
                    </div>
                </div>
            </div>

            <input type="hidden" name="columns[]" value="id">
            <input type="hidden" name="columns[]" value="user_name">
            <input type="hidden" name="columns[]" value="book_titles">
            <input type="hidden" name="columns[]" value="total_amount">
            <input type="hidden" name="columns[]" value="status">
            <input type="hidden" name="columns[]" value="created_at">

            <button type="submit" class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Export Orders
            </button>
        </form>

        <form action="{{ route('admin.orders.financial.export') }}" method="POST" class="border rounded p-4">
            @csrf
            <h3 class="font-semibold mb-3">Export Financial Report (Excel)</h3>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-sm text-gray-700 mb-1">Date From</label>
                    <input type="date" name="date_from" class="border rounded px-3 py-2 w-full">
                </div>
                <div>
                    <label class="block text-sm text-gray-700 mb-1">Date To</label>
                    <input type="date" name="date_to" class="border rounded px-3 py-2 w-full">
                </div>
            </div>
            <button type="submit" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Export Financials
            </button>
        </form>
    </div>
</div>

@if($orders->isEmpty())
    <p>No orders found in the system.</p>
@endif

@foreach($orders as $order)
    <div class="bg-white p-6 rounded shadow mb-4">
        <div class="flex justify-between items-center">
            <div>
                <p class="font-semibold">Order #{{ $order->id }}</p>
                <p>User: {{ $order->user->name }} ({{ $order->user->email }})</p>
                <p>Total: ₱{{ number_format($order->total_amount, 2) }}</p>
                <p>Status: 
                    <span class="px-2 py-1 rounded
                        @if($order->status === 'pending') bg-yellow-200 text-yellow-800
                        @elseif($order->status === 'processing') bg-blue-200 text-blue-800
                        @elseif($order->status === 'completed') bg-green-200 text-green-800
                        @elseif($order->status === 'cancelled') bg-red-200 text-red-800
                        @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
                <p>Placed: {{ $order->created_at->format('M d, Y H:i') }}</p>
            </div>

            <div class="flex flex-col space-y-2">
                <a href="{{ route('orders.show', $order) }}"
                   class="text-indigo-600 hover:underline">
                    View Details
                </a>

                {{-- Update status form --}}
                <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="border rounded px-2 py-1">
                        @foreach(['pending','processing','completed','cancelled'] as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 mt-1">
                        Update
                    </button>
                </form>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($order->orderItems as $item)
                <div class="bg-gray-100 p-2 rounded flex flex-col items-center">
                    <img src="{{ asset('storage/' . ($item->book->cover_image ?? 'books/default-book.jpg')) }}"
                         alt="{{ $item->book->title }}"
                         class="h-24 object-contain mb-2">
                    <p class="text-sm text-center">{{ $item->book->title }}</p>
                    <p class="text-xs text-gray-600">Qty: {{ $item->quantity }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endforeach

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

{{ $orders->links() }}
@endsection