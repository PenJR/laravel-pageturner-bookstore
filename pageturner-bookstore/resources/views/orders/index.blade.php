@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">My Orders</h1>

@if($orders->isEmpty())
    <p>You have no orders yet.</p>
@endif

@foreach($orders as $order)
    <div class="bg-white p-6 rounded shadow mb-4">
        <div class="flex justify-between items-center">
            <div>
                <p class="font-semibold">Order #{{ $order->id }}</p>
                <p>Total: ₱{{ number_format($order->total_amount, 2) }}</p>
                <p>Status: {{ ucfirst($order->status) }}</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('orders.show', $order) }}"
                   class="text-indigo-600 hover:underline">
                    View Details
                </a>
                @if($order->status === 'pending')
                    <form action="{{ route('orders.destroy', $order) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
                                onclick="return confirm('Are you sure you want to cancel this order?');">
                            Cancel
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Book previews --}}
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

{{ $orders->links() }}
@endsection