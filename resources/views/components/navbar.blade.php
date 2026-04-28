{{-- Navbar Component --}}
@props(['username' => null])

<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">

            {{-- Logo / Brand --}}
            <a href="{{ $username ? route('dashboard', ['username' => $username]) : route('login') }}"
               class="flex items-center gap-2">
                <span class="text-2xl">📱</span>
                <span class="font-bold text-lg bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
                    SmartStore
                </span>
            </a>

            {{-- Menu --}}
            @if($username)
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('dashboard', ['username' => $username]) }}"
                       class="px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition">
                        Dashboard
                    </a>
                    <a href="{{ route('pengelolaan', ['username' => $username]) }}"
                       class="px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition">
                        Pengelolaan
                    </a>
                    <a href="{{ route('profile', ['username' => $username]) }}"
                       class="px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition">
                        Profile
                    </a>
                </div>

                {{-- User info + Logout --}}
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-purple-50 rounded-full">
                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-purple-500 to-indigo-500 text-white flex items-center justify-center text-xs font-bold">
                            {{ strtoupper(substr($username, 0, 1)) }}
                        </div>
                        <span class="text-sm text-gray-700 font-medium">{{ $username }}</span>
                    </div>
                    <a href="{{ route('logout') }}"
                       class="text-sm text-red-600 hover:text-red-700 font-medium">
                        Logout
                    </a>
                </div>
            @else
                <span class="text-sm text-gray-500">Silakan login</span>
            @endif

        </div>

        {{-- Mobile menu --}}
        @if($username)
            <div class="md:hidden flex gap-1 pb-3 overflow-x-auto">
                <a href="{{ route('dashboard', ['username' => $username]) }}"
                   class="px-3 py-1.5 text-xs text-gray-700 bg-gray-100 hover:bg-purple-100 rounded-full whitespace-nowrap">Dashboard</a>
                <a href="{{ route('pengelolaan', ['username' => $username]) }}"
                   class="px-3 py-1.5 text-xs text-gray-700 bg-gray-100 hover:bg-purple-100 rounded-full whitespace-nowrap">Pengelolaan</a>
                <a href="{{ route('profile', ['username' => $username]) }}"
                   class="px-3 py-1.5 text-xs text-gray-700 bg-gray-100 hover:bg-purple-100 rounded-full whitespace-nowrap">Profile</a>
            </div>
        @endif

    </div>
</nav>