<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <button type="button"
                onclick="toggleSidebar()"
                class="inline-flex items-center justify-center p-2 rounded-lg hover:bg-gray-100 transition">
                <svg class="w-5 h-5 text-gray-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <h2 class="text-xl font-bold text-gray-800">
                Reminder Kontrak
            </h2>
        </div>
    </div>
</x-slot>

    <div class="p-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5">

            {{-- Header + Search --}}
            <div class="flex justify-between items-center mb-4">
                @if(session('success'))
                    <div class="text-sm text-green-700 bg-green-100 px-4 py-2 rounded-lg">
                        {{ session('success') }}
                    </div>
                @else
                    <div></div>
                @endif

                <div class="flex items-center gap-2">
                    <a href="{{ route('reminder-kontrak.generate-logs') }}"
                       class="bg-[#b91c1c] hover:bg-red-800 text-white text-sm font-semibold px-4 h-[38px] rounded-lg inline-flex items-center">
                        Generate Log
                    </a>

                    <form action="{{ route('reminder-kontrak.index') }}" method="GET" class="flex gap-2 items-center">

                        <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama / nomor kontrak..."
                            class="w-[240px] h-[38px] rounded-lg border border-gray-300 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-200"
                        >

                        <button
                            type="submit"
                            class="bg-[#c1121f] hover:bg-[#a80f1a] text-white text-sm font-semibold px-4 h-[38px] rounded-lg transition">
                            Cari
                        </button>
                    </form>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm">

                    <thead class="bg-[#c1121f] text-white">
                        <tr>
                            <th class="px-3 py-3 text-center">No</th>
                            <th class="px-3 py-3 text-left">Nama Pelanggan</th>
                            <th class="px-3 py-3 text-left">No Kontrak</th>
                            <th class="px-3 py-3 text-center">Sisa Waktu</th>
                            <th class="px-3 py-3 text-center">Reminder</th>
                            <th class="px-3 py-3 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($customers as $index => $customer)

                        <tr class="hover:bg-gray-50">

                            <td class="px-3 py-3 text-center">
                                {{ ($customers->currentPage() - 1) * $customers->perPage() + $index + 1 }}
                            </td>

                            <td class="px-3 py-3">
                                {{ $customer->nama_pelanggan }}
                            </td>

                            <td class="px-3 py-3">
                                {{ $customer->no_kontrak }}
                            </td>

                            <td class="px-3 py-3 text-center">
                                @if ($customer->sisa_hari <= 0)
                                    <span class="text-red-600 font-medium">Expired</span>
                                @else
                                    {{ $customer->sisa_hari }} hari
                                @endif
                            </td>

                            <td class="px-3 py-3 text-center">
                                @php
                                    $badgeClass = match($customer->kategori_reminder) {
                                        '1 bulan' => 'bg-red-100 text-red-600',
                                        '2 bulan' => 'bg-yellow-100 text-yellow-700',
                                        '3 bulan' => 'bg-blue-100 text-blue-600',
                                        'expired' => 'bg-gray-200 text-gray-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp

                                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ ucfirst($customer->kategori_reminder) }}
                                </span>
                            </td>

                            <td class="px-3 py-3 text-center">
                                @if ($customer->status === 'sudah dikirim')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Sudah Dikirim
                                    </span>
                                @elseif ($customer->status === 'gagal')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Gagal
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                        Belum Dikirim
                                    </span>
                                @endif
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="px-4 py-5 text-center text-gray-500">
                                Tidak ada data reminder yang cocok.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination + Rows --}}
            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                <form method="GET" action="{{ route('reminder-kontrak.index') }}" class="flex items-center gap-2">
                    <input type="hidden" name="search" value="{{ request('search') }}">

                    <label class="text-sm text-gray-600 font-medium">
                        Rows per page:
                    </label>

                    <select name="per_page"
                            onchange="this.form.submit()"
                            class="border border-gray-200 rounded-xl px-3 py-2 text-sm">

                        <option value="5" {{ request('per_page', 10) == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="20" {{ request('per_page', 10) == 20 ? 'selected' : '' }}>20</option>
                        <option value="30" {{ request('per_page', 10) == 30 ? 'selected' : '' }}>30</option>
                    </select>
                </form>

                {{ $customers->links() }}

            </div>

        </div>
    </div>
</x-app-layout>