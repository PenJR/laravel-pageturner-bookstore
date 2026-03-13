@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">My Cart</h1>

@if(!$cart || $cart->items->isEmpty())
    <div class="bg-white p-6 rounded shadow">
        <p>Your cart is empty.</p>
        <a href="{{ route('books.index') }}" class="text-indigo-600 hover:underline mt-2 inline-block">
            Continue Shopping
        </a>
    </div>
@else

{{-- Bulk Update Cart Form --}}
<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-4">Book</th>
                <th class="p-4">Price</th>
                <th class="p-4">Quantity</th>
                <th class="p-4">Subtotal</th>
                <th class="p-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($cart->items as $item)
                @php
                    $subtotal = $item->book->price * $item->quantity;
                    $total += $subtotal;
                @endphp
                <tr class="border-t">
                    {{-- Book Info --}}
                    <td class="p-4 flex items-center space-x-4">
                        <img src="{{ asset('storage/' . ($item->book->cover_image ?? 'books/default-book.jpg')) }}"
                             class="h-16 object-contain">
                        <div>
                            <p class="font-semibold">{{ $item->book->title }}</p>
                            <p class="text-sm text-gray-600">by {{ $item->book->author }}</p>
                        </div>
                    </td>

                    {{-- Price --}}
                    <td class="p-4">₱{{ number_format($item->book->price, 2) }}</td>

                    {{-- Quantity --}}
                    <td class="p-4">
                        <input type="number"
                               name="quantities[{{ $item->id }}]"
                               value="{{ $item->quantity }}"
                               min="1"
                               max="{{ $item->book->stock_quantity }}"
                               form="cart-update-form"
                               class="w-20 border-gray-300 rounded">
                    </td>

                    {{-- Subtotal --}}
                    <td class="p-4 font-semibold">₱{{ number_format($subtotal, 2) }}</td>

                    {{-- Actions --}}
                    <td class="p-4">
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-500 hover:text-red-700 text-sm px-2 py-1 border border-red-300 rounded hover:bg-red-50"
                                    onclick="return confirm('Remove this item from cart?')">
                                Remove
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Cart Actions --}}
<div class="flex justify-between items-center mt-6">
    <form action="{{ route('cart.update') }}" method="POST" id="cart-update-form">
        @csrf
        <button type="submit"
                class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Update Cart
        </button>
    </form>

    <div class="text-right">
        <p class="text-lg font-bold">Total: ₱{{ number_format($total, 2) }}</p>

        {{-- Checkout Button triggers modal --}}
        <button type="button"
                class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700"
                onclick="document.getElementById('checkout-modal').classList.remove('hidden')">
            Proceed to Checkout
        </button>
    </div>
</div>

{{-- Checkout Modal --}}
<div id="checkout-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-96 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-700"
                onclick="document.getElementById('checkout-modal').classList.add('hidden')">&times;</button>
        <h2 class="text-xl font-bold mb-4">Enter Your Address</h2>

        <form action="{{ route('cart.checkout') }}" method="POST">
            @csrf
            <label class="block mb-2 text-sm font-medium">Address</label>
            <input type="text" name="address"
                   value="{{ auth()->user()->address ?? '' }}"
                   class="w-full border-gray-300 rounded mb-4 p-2"
                   required>

            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 w-full">
                Place Order
            </button>
        </form>
    </div>
</div>

@endif
@endsection