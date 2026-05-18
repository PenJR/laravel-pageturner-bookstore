<nav class="sticky top-0 z-40 border-b border-indigo-400/30 bg-gradient-to-r from-indigo-700 via-indigo-600 to-blue-600 text-white shadow-lg backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">

            {{-- Left Side --}}
            <div class="flex items-center gap-6">

                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="text-xl font-bold tracking-tight">
                    PageTurner
                </a>

                {{-- Navigation Links --}}
                <div class="ml-4 hidden items-center space-x-2 md:flex">

                    <a href="{{ route('home') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('home') ? 'bg-white/20' : '' }}">
                        Home
                    </a>

                    <a href="{{ route('books.index') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('books.*') ? 'bg-white/20' : '' }}">
                        Books
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('categories.*') ? 'bg-white/20' : '' }}">
                        Categories
                    </a>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : '' }}">
                                Admin Tools
                            </a>

                            <a href="{{ route('admin.books.create') }}"
                               class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('admin.books.create') ? 'bg-white/20' : '' }}">
                                Add Book
                            </a>

                            <a href="{{ route('admin.categories.create') }}"
                               class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('admin.categories.create') ? 'bg-white/20' : '' }}">
                                Add Category
                            </a>
                        @endif
                    @endauth

                </div>
            </div>

            {{-- Right Side --}}
            <div class="flex items-center space-x-2 sm:space-x-3">

                @guest
                    <a href="{{ route('login') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50">
                        Register
                    </a>
                @endguest

                @auth

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}"
                       class="relative flex items-center rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('cart.*') ? 'bg-white/20' : '' }}">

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
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('orders.*') ? 'bg-white/20' : '' }}">
                        My Orders
                    </a>

                    <a href="{{ route('ai.chat') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('ai.chat') ? 'bg-white/20' : '' }}">
                        AI Assistant
                    </a>

                    <a href="{{ route('ai.recommend') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15 {{ request()->routeIs('ai.recommend') ? 'bg-white/20' : '' }}">
                        AI Discover
                    </a>

                    {{-- Username --}}
                    <a href="{{ route('profile.show') }}" class="hidden rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-sm text-indigo-100 transition hover:bg-white/20 hover:text-white sm:block">
                        {{ auth()->user()->name }}
                    </a>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-white/15">
                            Logout
                        </button>
                    </form>

                @endauth

            </div>
        </div>
    </div>
</nav>