<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">
                Detail Data
            </h2>

            <a href="{{ route('pelanggan.index') }}"
               class="text-sm text-gray-600 hover:underline">
               ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-3xl shadow-md p-8">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-10 text-sm">

                    {{-- Kolom Kiri --}}
                    <div class="border-b pb-2">
                        <span class="text-gray-500">Nama Pelanggan</span>
                        <div class="font-semibold">
                            {{ $pelanggan->nama_pelanggan ?? '-' }}
                        </div>
                    </div>

                    <div class="border-b pb-2">
                        <span class="text-gray-500">No Kontrak</span>
                        <div class="font-semibold">
                            {{ $pelanggan->no_kontrak ?? '-' }}
                        </div>
                    </div>

                    <div class="border-b pb-2">
                        <span class="text-gray-500">Nama Pejabat Telkom</span>
                        <div class="font-semibold">
                            {{ $pelanggan->nama_pejabat_telkom ?? '-' }}
                        </div>
                    </div>

                    <div class="border-b pb-2">
                        <span class="text-gray-500">Nama PIC</span>
                        <div class="font-semibold">
                            {{ $pelanggan->nama_pic ?? '-' }}
                        </div>
                    </div>

                    <div class="border-b pb-2">
                        <span class="text-gray-500">No HP PIC</span>
                        <div class="font-semibold">
                            {{ $pelanggan->no_hp_pic ?? '-' }}
                        </div>
                    </div>

                    <div class="border-b pb-2">
                        <span class="text-gray-500">Layanan</span>
                        <div class="font-semibold">
                            {{ $pelanggan->layanan_pelanggan ?? '-' }}
                        </div>
                    </div>

                    <div class="border-b pb-2">
                        <span class="text-gray-500">Awal Kontrak</span>
                        <div class="font-semibold">
                            {{ $pelanggan->awal_kontrak 
                                ? \Carbon\Carbon::parse($pelanggan->awal_kontrak)->format('d/m/Y') 
                                : '-' }}
                        </div>
                    </div>

                    <div class="border-b pb-2">
                        <span class="text-gray-500">Akhir Kontrak</span>
                        <div class="font-semibold">
                            {{ $pelanggan->akhir_kontrak 
                                ? \Carbon\Carbon::parse($pelanggan->akhir_kontrak)->format('d/m/Y') 
                                : '-' }}
                        </div>
                    </div>

                    <div class="border-b pb-2">
                        <span class="text-gray-500">Jangka Waktu</span>
                        <div class="font-semibold">
                            {{ $pelanggan->jangka_waktu ?? '-' }}
                        </div>
                    </div>

                    <div class="border-b pb-2">
                        <span class="text-gray-500">Pendapatan</span>
                        <div class="font-semibold">
                            Rp {{ number_format($pelanggan->pendapatan ?? 0,0,',','.') }}
                        </div>
                    </div>

                    <div class="md:col-span-2 border-b pb-2">
                        <span class="text-gray-500">Alamat</span>
                        <div class="font-semibold">
                            {{ $pelanggan->alamat ?? '-' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>