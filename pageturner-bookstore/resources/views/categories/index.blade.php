@extends('layouts.app')

@section('title', 'Categories - PageTurner')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Categories</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($categories as $category)
            <a href="{{ route('categories.show', $category) }}" class="block p-4 rounded-lg border hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <h2 class="font-bold text-lg">{{ $category->name }}</h2>
                    <span class="text-gray-500 text-sm">{{ $category->books_count }} books</span>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $categories->links() }}
    </div>
</div>
@endsection
