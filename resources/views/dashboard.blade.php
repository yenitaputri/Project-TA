<x-app-layout>
<x-slot name="header">
    <div class="flex items-center justify-between">

        <div class="flex items-center gap-3">
            {{-- tombol strip --}}
            <button type="button"
                onclick="toggleSidebar()"
                class="inline-flex items-center justify-center p-2 rounded-lg hover:bg-gray-100 transition">
                <svg class="w-5 h-5 text-gray-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            {{-- JUDUL --}}
            <h2 class="text-xl font-bold text-gray-800">
                Dashboard
            </h2>
        </div>


            <div class="inline-flex items-center gap-3 bg-white border border-gray-200 rounded-xl px-4 py-2 shadow-sm">
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <input type="date"
                        name="start_date"
                        value="{{ $startDate ?? '' }}"
                        class="border border-gray-200 rounded-lg px-2 py-1 text-sm">

                    <span class="text-gray-400 text-sm">-</span>

                    <input type="date"
                        name="end_date"
                        value="{{ $endDate ?? '' }}"
                        class="border border-gray-200 rounded-lg px-2 py-1 text-sm">

                    <button type="submit"
                        class="p-2 bg-red-700 text-white rounded-lg hover:bg-red-800 transition hover:scale-105 active:scale-95"
                        title="Filter">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2l-7 7v5l-4 2v-7L3 6V4z"/>
                        </svg>
                    </button>

                    <a href="{{ route('dashboard') }}"
                        class="p-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition hover:scale-105 active:scale-95"
                        title="Reset">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M4 4v5h5M20 20v-5h-5M5 9a7 7 0 0112-3M19 15a7 7 0 01-12 3"/>
                        </svg>
                    </a>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @php
                $max = collect($top)->max('value') ?: 1;
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

                <div class="bg-white rounded-3xl shadow-md p-6 flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center">
                        <svg class="w-7 h-7 text-red-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Total Pelanggan</div>
                        <div class="text-3xl font-bold text-gray-800">{{ $totalPelanggan }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-md p-6 flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center">
                        <svg class="w-7 h-7 text-red-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Kontrak Aktif</div>
                        <div class="text-3xl font-bold text-gray-800">{{ $kontrakAktif }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-md p-6 flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center">
                        <svg class="w-7 h-7 text-red-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M4 19V5M8 19V11M12 19V7M16 19V14M20 19V9" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Total Pendapatan</div>
                        <div class="text-3xl font-bold text-gray-800">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 mt-10">

                <div class="xl:col-span-2 space-y-8">

                    <div class="bg-white rounded-3xl shadow-md overflow-hidden">
                        <div class="bg-red-700 px-6 py-4 rounded-t-3xl">
                            <div class="text-white font-bold text-lg">
                                Top 5 Pelanggan by Pendapatan
                            </div>
                            <div class="text-white/80 text-xs">
                                Data berdasarkan pendapatan kontrak
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            @forelse ($top as $row)
                                <div class="grid grid-cols-12 gap-3 items-center min-w-0">
                                    <div class="col-span-12 md:col-span-4 text-sm text-gray-700 truncate">
                                        {{ $row['name'] }}
                                    </div>

                                    <div class="col-span-12 md:col-span-6">
                                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-3 bg-gradient-to-r from-red-600 to-red-800 rounded-full"
                                                style="width: {{ ($row['value'] / $max) * 100 }}%">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-span-12 md:col-span-2 text-right text-sm font-semibold text-gray-700">
                                        Rp {{ number_format($row['value'], 0, ',', '.') }}
                                    </div>
                                </div>
                            @empty
                                <div class="text-sm text-gray-500">Belum ada data pendapatan pelanggan.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl shadow-md overflow-hidden">
                        <div class="bg-red-700 px-6 py-4 rounded-t-3xl">
                            <div class="text-white font-bold text-lg">
                                Log Aktivitas Reminder Sistem
                            </div>
                        </div>

                        <div class="p-6 space-y-4 text-sm">
                            @forelse ($logs as $log)
                                <div>
                                    {{ $log['tanggal'] }} - Reminder {{ $log['kategori'] }} -
                                    {{ $log['pelanggan'] }} ({{ ucfirst($log['status']) }})
                                </div>
                            @empty
                                <div class="text-gray-500">Belum ada log aktivitas reminder.</div>
                            @endforelse
                        </div>
                    </div>

                </div>

                <div class="bg-white rounded-3xl shadow-md overflow-hidden">
                    <div class="bg-red-700 px-6 py-4 rounded-t-3xl">
                        <div class="text-white font-bold text-lg">
                            Pelanggan Hampir Habis Kontrak
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex flex-wrap gap-2 mb-5">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-700 text-white">
                                &lt; 30 hari
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                31 - 60 hari
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                61 - 90 hari
                            </span>
                        </div>

                        <div class="space-y-3 max-h-72 overflow-y-auto pr-2">
                            @forelse ($exp as $row)
                                <div class="flex items-center justify-between text-sm">
                                    <div class="text-gray-700 truncate">
                                        {{ $row['name'] }}
                                    </div>
                                    <div class="text-gray-500 font-medium">
                                        {{ $row['days'] }} hari
                                    </div>
                                </div>
                            @empty
                                <div class="text-sm text-gray-500">
                                    Belum ada pelanggan yang mendekati akhir kontrak.
                                </div>
                            @endforelse
                        </div>

                        <button class="mt-5 w-full text-center text-sm text-gray-600 hover:text-gray-800 transition">
                            Tampilkan lebih sedikit
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>