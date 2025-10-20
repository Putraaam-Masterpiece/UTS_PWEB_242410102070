<nav class="bg-white shadow-md fixed w-full top-0 left-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
        {{-- Logo --}}
        <a href="/" class="text-2xl font-bold text-purple-700 hover:text-green-600 transition">
            📚 Perpustakaan
        </a>

        {{-- Navigation Links --}}
        <div class="hidden md:flex space-x-6 font-medium text-gray-700">
            
            <a href="/dashboard?username={{ request('username') }}" class="hover:text-green-600 transition">Dashboard</a>
            <a href="/pengelolaan?username={{ request('username') }}" class="hover:text-green-600 transition">Pengelolaan Buku</a>
            <a href="/profil?username={{ request('username') }}" class="hover:text-green-600 transition">Profil</a>
            
        </div>

        {{-- Username & Logout --}}
        <div class="hidden md:flex items-center space-x-4">
            @if(request()->has('username'))
                <span class="text-gray-600 text-sm">
                    Halo, <strong class="text-purple-700">{{ request('username') }}</strong>
                </span>
            @endif   
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                    class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold py-1 px-3 rounded-lg shadow-md hover:opacity-90 transition-all duration-200">
                    Logout
                </button>
            </form>
            
        </div>

        {{-- Mobile Menu Button --}}
        <button id="menu-btn" class="block md:hidden focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-700" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    {{-- Mobile Dropdown --}}
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
        
        <a href="/dashboard?username={{ request('username') }}" class="block px-6 py-2 text-gray-700 hover:bg-gray-50">Dashboard</a>
        <a href="/pengelolaan?username={{ request('username') }}" class="block px-6 py-2 text-gray-700 hover:bg-gray-50">Pengelolaan Buku</a>
        <a href="/profil?username={{ request('username') }}" class="block px-6 py-2 text-gray-700 hover:bg-gray-50">Profil</a>
        
    </div>

    {{-- Script Toggle Menu --}}
    <script>
        document.getElementById('menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</nav>
