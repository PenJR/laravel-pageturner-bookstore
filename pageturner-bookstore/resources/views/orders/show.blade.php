@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Order #{{ $order->id }}</h1>

@foreach($order->orderItems as $item)
    <div class="bg-white p-4 rounded shadow mb-3">
        <p><strong>{{ $item->book->title }}</strong></p>
        <p>Quantity: {{ $item->quantity }}</p>
        <p>Unit Price: ₱{{ number_format($item->unit_price, 2) }}</p>
        <p>Subtotal: ₱{{ number_format($item->unit_price * $item->quantity, 2) }}</p>
    </div>
@endforeach

<p class="mt-4 font-bold">
    Total: ₱{{ number_format($order->total_amount, 2) }}
</p>

<p>Status: {{ ucfirst($order->status) }}</p>

@if($order->status === 'pending')
    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="mt-4">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600"
                onclick="return confirm('Are you sure you want to cancel this order?');">
            Cancel Order
        </button>
    </form>
@endif
@endsection