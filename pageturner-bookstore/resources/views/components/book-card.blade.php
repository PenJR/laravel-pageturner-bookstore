<a href="{{ route('books.show', $book) }}" class="group block">
    <div class="border rounded-lg overflow-hidden bg-white hover:shadow-lg transition">
        <div class="h-48 bg-gray-100 flex items-center justify-center">
            @if($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}"
                     alt="{{ $book->title }}"
                     class="h-full object-contain">
            @else
                <svg class="h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5
                             18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477
                             18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                    </path>
                </svg>
            @endif
        </div>

        <div class="p-4">
            <h3 class="font-semibold text-lg text-gray-900 group-hover:text-indigo-600">
                {{ $book->title }}
            </h3>
            <p class="text-sm text-gray-600 mt-1">{{ $book->author }}</p>
            <p class="text-indigo-600 font-bold mt-2">${{ number_format($book->price, 2) }}</p>
        </div>
    </div>
</a>
