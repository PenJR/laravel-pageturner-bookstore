@extends('layouts.app')

@section('title', $category->name . ' - PageTurner')

@section('content')
<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="md:flex">
        {{-- Left side (category info) --}}
        <div class="md:w-1/3 bg-gray-100 p-8 flex flex-col justify-center">
            <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
            <p class="text-gray-600 mt-2">
                {{ $category->books_count }} books in this category.
            </p>

            @auth
                @if(auth()->user()->isAdmin())
                    <div class="mt-6 flex space-x-4">
                        <a href="{{ route('admin.categories.edit', $category) }}"
                            class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
                            Edit
                        </a>

                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                              onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
                                Delete
                            </button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>

        {{-- Right side (books list) --}}
        <div class="md:w-2/3 p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Books</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($category->books as $book)
                    <a href="{{ route('books.show', $book) }}"
                       class="block border rounded-lg p-4 hover:shadow-md transition">
                        <h3 class="font-bold">{{ $book->title }}</h3>
                        <p class="text-gray-600 text-sm mt-1">by {{ $book->author }}</p>
                        <p class="text-indigo-600 font-bold mt-2">${{ number_format($book->price, 2) }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
