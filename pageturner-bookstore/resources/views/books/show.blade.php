@extends('layouts.app')

@section('title', $book->title . ' - PageTurner')

@section('content')
<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="md:flex">

        {{-- Book Cover --}}
        <div class="md:w-1/3 bg-gray-200 p-8 flex items-center justify-center">
            <img src="{{ asset('storage/' . ($book->cover_image ?? 'books/default-book.jpg')) }}"
                 alt="{{ $book->title }}"
                 class="max-h-96 object-contain">
        </div>

        {{-- Book Details --}}
        <div class="md:w-2/3 p-8">

            <span class="text-indigo-600 text-sm font-medium">
                {{ $book->category->name }}
            </span>

            <h1 class="text-3xl font-bold text-gray-900 mt-2">
                {{ $book->title }}
            </h1>

            <p class="text-xl text-gray-600 mt-1">
                by {{ $book->author }}
            </p>

            {{-- Rating --}}
            <div class="flex items-center mt-4">
                @for ($i = 1; $i <= 5; $i++)
                    <svg class="h-6 w-6 {{ $i <= round($book->average_rating) ? 'text-yellow-400' : 'text-gray-300' }}"
                         fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921
                                 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462
                                 c.969 0 1.371 1.24.588 1.81l-2.8 2.034
                                 a1 1 0 00-.364 1.118l1.07 3.292
                                 c.3.921-.755 1.688-1.54 1.118
                                 l-2.8-2.034a1 1 0 00-1.175 0
                                 l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118
                                 l1.07-3.292a1 1 0 00-.364-1.118
                                 L2.98 8.72c-.783-.57-.38-1.81.588-1.81
                                 h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                @endfor
                <span class="ml-2 text-gray-600">
                    {{ number_format($book->average_rating, 1) }}
                    ({{ $book->reviews->count() }} reviews)
                </span>
            </div>

            {{-- Price --}}
            <p class="text-3xl font-bold text-indigo-600 mt-4">
                ₱{{ number_format($book->price, 2) }}
            </p>

            {{-- Stock --}}
            <div class="mt-2">
                <span class="text-sm {{ $book->stock_quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                    @if ($book->stock_quantity > 0)
                        In Stock ({{ $book->stock_quantity }} available)
                    @else
                        Out of Stock
                    @endif
                </span>
            </div>

            {{-- Messages --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-2 rounded mt-4">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-2 rounded mt-4">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Order Form --}}
            @if($book->stock_quantity > 0)
                @auth
                    <form action="{{ route('cart.add', $book) }}" method="POST" class="mt-4 flex items-center space-x-2">
                        @csrf
                        <input type="number" name="quantity" value="1"
                               min="1" max="{{ $book->stock_quantity }}"
                               class="border-gray-300 rounded-md w-20" required>
                        <button type="submit"
                                class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                            Add to Cart
                        </button>
                    </form>
                @else
                    <p class="mt-4 text-sm text-gray-600">
                        <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">
                            Login
                        </a>
                        to order this book.
                    </p>
                @endauth
            @endif

            {{-- Book Info --}}
            <div class="mt-4">
                <p class="text-gray-600 text-sm">
                    <strong>ISBN:</strong> {{ $book->isbn }}
                </p>
            </div>

            {{-- Description --}}
            <div class="mt-6">
                <h3 class="font-semibold text-gray-800">Description</h3>
                <p class="text-gray-600 mt-2">{{ $book->description }}</p>
            </div>

            {{-- Admin Controls --}}
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="mt-6 flex space-x-4">
                        <a href="{{ route('admin.books.edit', $book) }}"
                           class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                            Edit Book
                        </a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                              onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                Delete Book
                            </button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</div>

{{-- ================= REVIEWS ================= --}}
<div class="mt-8">
    <h2 class="text-2xl font-bold mb-6">Customer Reviews</h2>

    @auth
        @php
            $userReview = $book->reviews->firstWhere('user_id', auth()->id());
            $hasPurchased = auth()->user()->orders()
                ->whereIn('status', ['approved','completed'])
                ->whereHas('orderItems', fn($q) => $q->where('book_id', $book->id))
                ->exists();
        @endphp

        @if($hasPurchased)
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="font-semibold text-lg mb-4">
                    {{ $userReview ? 'Update Your Review' : 'Write a Review' }}
                </h3>

                <form action="{{ route('reviews.store', $book) }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Rating</label>
                        <select name="rating" class="border-gray-300 rounded-md w-full" required>
                            <option value="">Select rating</option>
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ $userReview && $userReview->rating == $i ? 'selected' : '' }}>
                                    {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Comment</label>
                        <textarea name="comment" rows="4"
                                  class="w-full border-gray-300 rounded-md"
                                  placeholder="Share your thoughts...">{{ $userReview->comment ?? '' }}</textarea>
                    </div>

                    <button class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                        {{ $userReview ? 'Update Review' : 'Submit Review' }}
                    </button>
                </form>
            </div>
        @else
            <x-alert type="info">You can only review books you have purchased.</x-alert>
        @endif
    @else
        <x-alert type="info">
            <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Login</a> to write a review.
        </x-alert>
    @endauth

    {{-- Display all reviews --}}
    @forelse ($book->reviews as $review)
        <div class="bg-white rounded-lg shadow p-6 mb-4">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-semibold">{{ $review->user->name }}</p>
                    <div class="flex items-center mt-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="h-4 w-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"
                                 fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921
                                         1.603-.921 1.902 0l1.07 3.292
                                         a1 1 0 00.95.69h3.462
                                         c.969 0 1.371 1.24.588 1.81
                                         l-2.8 2.034a1 1 0 00-.364 1.118
                                         l1.07 3.292c.3.921-.755
                                         1.688-1.54 1.118l-2.8-2.034
                                         a1 1 0 00-1.175 0
                                         l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118
                                         l1.07-3.292a1 1 0 00-.364-1.118
                                         L2.98 8.72c-.783-.57-.38-1.81.588-1.81
                                         h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <span class="text-gray-500 text-sm">{{ $review->created_at->diffForHumans() }}</span>
                    @auth
                        @if(auth()->id() === $review->user_id || auth()->user()->isAdmin())
                            <form action="{{ route('reviews.destroy', $review) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 text-sm">Delete</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>

            @if($review->comment)
                <p class="text-gray-600 mt-3">{{ $review->comment }}</p>
            @endif
        </div>
    @empty
        <x-alert type="info">No reviews yet. Be the first to review this book!</x-alert>
    @endforelse
</div>
@endsection