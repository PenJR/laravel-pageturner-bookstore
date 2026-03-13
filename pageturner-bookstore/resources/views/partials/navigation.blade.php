<nav class="bg-indigo-600 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Left Side --}}
            <div class="flex items-center">

                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="text-xl font-bold">
                    PageTurner
                </a>

                {{-- Navigation Links --}}
                <div class="hidden md:flex ml-10 space-x-4">

                    <a href="{{ route('home') }}"
                       class="hover:bg-indigo-700 px-3 py-2 rounded-md">
                        Home
                    </a>

                    <a href="{{ route('books.index') }}"
                       class="hover:bg-indigo-700 px-3 py-2 rounded-md">
                        Books
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="hover:bg-indigo-700 px-3 py-2 rounded-md">
                        Categories
                    </a>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.books.create') }}"
                               class="hover:bg-indigo-700 px-3 py-2 rounded-md">
                                Add Book
                            </a>

                            <a href="{{ route('admin.categories.create') }}"
                               class="hover:bg-indigo-700 px-3 py-2 rounded-md">
                                Add Category
                            </a>
                        @endif
                    @endauth

                </div>
            </div>

            {{-- Right Side --}}
            <div class="flex items-center space-x-4">

                @guest
                    <a href="{{ route('login') }}"
                       class="hover:bg-indigo-700 px-3 py-2 rounded-md">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-white text-indigo-600 px-4 py-2 rounded-md font-medium">
                        Register
                    </a>
                @endguest

                @auth

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}"
                       class="relative hover:bg-indigo-700 px-3 py-2 rounded-md flex items-center">

                        🛒 Cart

                        @if(auth()->user()->cart && auth()->user()->cart->items->count() > 0)
                            <span class="absolute -top-1 -right-2 bg-red-500 text-white text-xs
                                         rounded-full px-2 py-0.5">
                                {{ auth()->user()->cart->items->count() }}
                            </span>
                        @endif
                    </a>

                    {{-- Orders --}}
                    <a href="{{ route('orders.index') }}"
                       class="hover:bg-indigo-700 px-3 py-2 rounded-md">
                        My Orders
                    </a>

                    {{-- Username --}}
<a href="{{ route('profile.show') }}" class="text-indigo-200 hover:text-white transition">
    {{ auth()->user()->name }}
</a>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="hover:bg-indigo-700 px-3 py-2 rounded-md">
                            Logout
                        </button>
                    </form>

                @endauth

            </div>
        </div>
    </div>
</nav>