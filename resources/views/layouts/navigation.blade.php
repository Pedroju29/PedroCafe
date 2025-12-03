<nav class="shadow-md text-amber-200" style="background-color: #c8a27a;">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Left: Logo + Links -->
            <div class="flex items-center space-x-8">
                <a href="{{ url('/') }}" class="text-2xl font-bold tracking-wide text-amber-300">
                    Pedro <span class="text-amber-400">Café</span>
                </a>

                <a href="{{ route('menu.index') }}"
                   class="text-sm hover:text-amber-400 transition">
                    Menu
                </a>

                <a href="{{ route('cart.index') }}"
                   class="text-sm hover:text-amber-400 transition">
                    Cart
                </a>
            </div>

            <!-- Right: Auth -->
            <div class="flex items-center space-x-4">
                @auth
                    <span class="text-amber-300" >
                        {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1 rounded-md bg-amber-600 text-[#4b2e1e] font-medium hover:bg-amber-500 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3 py-1 rounded-md border border-amber-400 text-amber-300 hover:bg-amber-400 hover:text-[#4b2e1e] transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-3 py-1 rounded-md bg-amber-500 text-[#4b2e1e] font-bold hover:bg-amber-400 transition">
                        Register
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>
