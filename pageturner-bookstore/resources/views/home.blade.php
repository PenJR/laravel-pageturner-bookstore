@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Featured Books</h1>

    @if($featuredBooks->isEmpty())
        <div class="text-gray-500">
            No featured books yet.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($featuredBooks as $book)
                <div class="border rounded-lg overflow-hidden hover:shadow-lg transition">
                    <div class="bg-gray-100 h-48 flex items-center justify-center">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}"
                                 alt="{{ $book->title }}"
                                 class="h-full object-contain">
                        @else
                            <svg class="h-20 w-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5
                                      18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0
                                      3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746
                                      0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        @endif
                    </div>

                    <div class="p-4">
                        <h3 class="font-bold text-lg">{{ $book->title }}</h3>
                        <p class="text-gray-600 text-sm mt-1">by {{ $book->author }}</p>

                        <div class="mt-3 flex items-center justify-between">
                            <span class="font-bold text-indigo-600">${{ number_format($book->price, 2) }}</span>
                            <a href="{{ route('books.show', $book) }}"
                               class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 transition">
                               View
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
