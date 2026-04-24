<nav class="bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo/Brand -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold">MyBlog</a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex space-x-6">
                <a href="{{ route('home') }}" class="hover:text-blue-200 transition">Home</a>
                <a href="/about" class="hover:text-blue-200 transition">About</a>
                <a href="/contact" class="hover:text-blue-200 transition">Contact</a>
                <a href="/users" class="hover:text-blue-200 transition">Users</a>
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center space-x-4">
                @if (Auth::check())
                    <span class="text-sm">Welcome, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-700 px-4 py-2 rounded transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="bg-green-500 hover:bg-green-700 px-4 py-2 rounded transition">
                        Sign Up
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>