<aside id="app-sidebar"
    class="w-[260px] lg:w-[280px] shrink-0 min-h-screen bg-white border-r border-gray-200 flex flex-col transition-all duration-300">

    {{-- Logo --}}
    <div class="px-6 py-6 flex items-center justify-center">
        <a href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logo_telkom.png') }}"
                 alt="Telkom Indonesia"
                 class="h-10 md:h-20 object-contain cursor-pointer">
        </a>
    </div>

    {{-- Menu --}}
    <nav class="px-4 flex-1">
        {{-- Beranda --}}
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold
                  {{ request()->routeIs('dashboard') ? 'bg-[#b91c1c] text-white' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      d="M3 10.5L12 3l9 7.5V21a1.5 1.5 0 0 1-1.5 1.5H4.5A1.5 1.5 0 0 1 3 21v-10.5z"/>
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      d="M9 22.5V15h6v7.5"/>
            </svg>
            <span>Beranda</span>
        </a>

        {{-- Data Pelanggan --}}
        <a href="{{ route('pelanggan.index') }}"
           class="mt-3 flex items-center gap-3 px-4 py-3 rounded-xl font-semibold
                  {{ request()->routeIs('pelanggan.*') ? 'bg-[#b91c1c] text-white' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      d="M4 4h7v7H4V4zm9 0h7v7h-7V4zM4 13h7v7H4v-7zm9 0h7v7h-7v-7z"/>
            </svg>
            <span>Data Pelanggan</span>
        </a>

        {{-- Reminder Kontrak --}}
        <a href="{{ route('reminder-kontrak.index') }}"
           class="mt-3 flex items-center gap-3 px-4 py-3 rounded-xl font-semibold
                  {{ request()->routeIs('reminder-kontrak.*') ? 'bg-[#b91c1c] text-white' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6.002 6.002 0 0 0-4-5.659V4a2 2 0 1 0-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5"/>
                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      d="M9 17a3 3 0 0 0 6 0"/>
            </svg>
            <span>Reminder Kontrak</span>
        </a>
    </nav>

    {{-- Logout --}}
    <div class="px-4 pb-6">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-gray-700 hover:bg-gray-100">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M10 17l5-5-5-5"/>
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M15 12H3"/>
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M21 21V3a2 2 0 0 0-2-2h-7"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>