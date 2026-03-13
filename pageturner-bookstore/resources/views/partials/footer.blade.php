<footer class="bg-gray-800 text-white py-10 mt-12">

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">

{{-- Brand --}}
<div>

<h3 class="text-xl font-bold mb-3">
📚 PageTurner Bookstore
</h3>

<p class="text-gray-400">
Your destination for quality books at great prices.
Discover new titles, explore categories, and share reviews with other readers.
</p>

</div>

{{-- Quick Links --}}
<div>

<h3 class="text-lg font-semibold mb-4">
Quick Links
</h3>

<ul class="space-y-2">

<li>
<a href="{{ route('home') }}"
class="text-gray-400 hover:text-white transition">
Home
</a>
</li>

<li>
<a href="{{ route('books.index') }}"
class="text-gray-400 hover:text-white transition">
Browse Books
</a>
</li>

<li>
<a href="{{ route('categories.index') }}"
class="text-gray-400 hover:text-white transition">
Categories
</a>
</li>

</ul>

</div>

{{-- Contact --}}
<div>

<h3 class="text-lg font-semibold mb-4">
Contact
</h3>

<p class="text-gray-400">
Email: support@pageturner.com
</p>

<p class="text-gray-400 mt-2">
Phone: (123) 456-7890
</p>

</div>

</div>

<div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">

<p>
© {{ date('Y') }} PageTurner Bookstore. All rights reserved.
</p>

</div>

</div>

</footer>