<nav class="bg-indigo-800 text-white" x-data="navigationBar()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                @auth
                    <a href="/dashboard" class="text-xl font-bold hover:text-indigo-200 transition-colors duration-200">
                        Asset System
                    </a>
                @else
                    <h1 class="text-xl font-bold">Asset System</h1>
                @endauth
            </div>

            @auth
            <!-- Desktop Menu -->
            <div class="hidden md:flex md:items-center space-x-6">
                <a href="/dashboard" class="hover:bg-indigo-700 px-3 py-2 rounded transition-colors duration-200">Dashboard</a>
                <a href="/assets" class="hover:bg-indigo-700 px-3 py-2 rounded transition-colors duration-200">Assets List</a>
                @if(Auth::user()->hasPermission('manage_users'))
                    <a href="/users" class="hover:bg-indigo-700 px-3 py-2 rounded transition-colors duration-200">User Management</a>
                @endif

                <!-- Account Dropdown -->
                <div class="relative" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" class="flex items-center px-3 py-2 rounded hover:bg-indigo-700 transition-colors duration-200">
                        {{ Auth::user()->name }}
                        <svg class="ml-2 h-4 w-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-40 bg-white text-gray-800 rounded shadow-lg z-50">
                        <a href="{{ route('profile.show') }}" class="block px-4 py-2 hover:bg-gray-100 transition-colors duration-200">Account Info</a>
                        @if(Auth::user()->hasPermission('view_history'))
                            <a href="/history" class="block px-4 py-2 hover:bg-gray-100 transition-colors duration-200">History Logs</a>
                        @endif
                        <div class="border-t border-gray-100"></div>
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 transition-colors duration-200">Logout</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex items-center md:hidden">
                <button @click="$wire.toggleMobileMenu()" class="focus:outline-none p-2 rounded hover:bg-indigo-700 transition-colors duration-200">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!$wire.isMobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="$wire.isMobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            @endauth
        </div>
    </div>

    @auth
    <!-- Mobile Menu -->
    <div x-show="$wire.isMobileMenuOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="transform -translate-x-full opacity-0" x-transition:enter-end="transform translate-x-0 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="transform translate-x-0 opacity-100" x-transition:leave-end="transform -translate-x-full opacity-0" class="md:hidden bg-indigo-900 border-t border-indigo-700" x-cloak>
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="/dashboard" @click="$wire.closeMobileMenu()" class="block px-3 py-3 rounded hover:bg-indigo-700 transition-all duration-200 hover:translate-x-1">Dashboard</a>
            <a href="/assets" @click="$wire.closeMobileMenu()" class="block px-3 py-3 rounded hover:bg-indigo-700 transition-all duration-200 hover:translate-x-1">Assets List</a>
            @if(Auth::user()->hasPermission('manage_users'))
                <a href="/users" @click="$wire.closeMobileMenu()" class="block px-3 py-3 rounded hover:bg-indigo-700 transition-all duration-200 hover:translate-x-1">User Management</a>
            @endif
            <a href="{{ route('profile.show') }}" @click="$wire.closeMobileMenu()" class="block px-3 py-3 rounded hover:bg-indigo-700 transition-all duration-200 hover:translate-x-1">Account Info</a>
            @if(Auth::user()->hasPermission('view_history'))
                <a href="/history" @click="$wire.closeMobileMenu()" class="block px-3 py-3 rounded hover:bg-indigo-700 transition-all duration-200 hover:translate-x-1">History Logs</a>
            @endif
            <div class="border-t border-indigo-700 pt-2 mt-2">
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-3 rounded hover:bg-indigo-700 transition-all duration-200 hover:translate-x-1">Logout</button>
                </form>
            </div>
        </div>
    </div>
    @endauth
</nav>

<script>
function navigationBar() {
    return {
        // Alpine.js component logic can be added here if needed
    }
}
</script>
