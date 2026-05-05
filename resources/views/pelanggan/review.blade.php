<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">Review Hasil Ekstraksi</h2>
            <a href="{{ route('pelanggan.index') }}" class="text-sm text-gray-600 hover:underline">Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-md p-6 space-y-6">

                {{-- Info file --}}
                <div class="text-sm text-gray-600 space-y-1">
                    <div><span class="font-semibold">File:</span> {{ $dokumen->nama_file }}</div>
                    <div><span class="font-semibold">Status:</span> {{ $dokumen->status }}</div>
                </div>

                {{-- Form review (editable) --}}
                <form method="POST" action="{{ route('pelanggan.storeFromDokumen', $dokumen->id) }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">No Kontrak</label>
                            <input name="no_kontrak"
                                   value="{{ old('no_kontrak', $data['no_kontrak'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Layanan Pelanggan</label>
                            <input name="layanan_pelanggan"
                                   value="{{ old('layanan_pelanggan', $data['layanan_pelanggan'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Nama Pelanggan</label>
                            <input name="nama_pelanggan"
                                   value="{{ old('nama_pelanggan', $data['nama_pelanggan'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Nama Pejabat Telkom</label>
                            <input name="nama_pejabat_telkom"
                                   value="{{ old('nama_pejabat_telkom', $data['nama_pejabat_telkom'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Nama PIC</label>
                            <input name="nama_pic"
                                   value="{{ old('nama_pic', $data['nama_pic'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">No HP PIC</label>
                            <input name="no_hp_pic"
                                   value="{{ old('no_hp_pic', $data['no_hp_pic'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Alamat</label>
                        <textarea name="alamat" rows="2"
                                  class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">{{ old('alamat', $data['alamat'] ?? '') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Awal Kontrak</label>
                            <input type="date" name="awal_kontrak"
                                   value="{{ old('awal_kontrak', $data['awal_kontrak'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Akhir Kontrak</label>
                            <input type="date" name="akhir_kontrak"
                                   value="{{ old('akhir_kontrak', $data['akhir_kontrak'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Tanggal TTD</label>
                            <input type="date" name="tanggal_ttd"
                                   value="{{ old('tanggal_ttd', $data['tanggal_ttd'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Jangka Waktu</label>
                            <input name="jangka_waktu"
                                   value="{{ old('jangka_waktu', $data['jangka_waktu'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Pendapatan/Biaya </label>
                            <input name="pendapatan"
                                   value="{{ old('pendapatan', $data['pendapatan'] ?? '') }}"
                                   class="mt-1 w-full border border-gray-200 rounded-xl px-3 py-2 text-sm">
                            <p class="text-xs text-gray-500 mt-1">Isi angka saja. Contoh: 3500000</p>
                        </div>
                    </div>

                    @if($errors->any())
                        <div class="p-3 rounded-xl bg-red-50 text-red-700 text-sm">
                            <ul class="list-disc pl-5">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="flex justify-end gap-2 pt-2">
                        <a href="{{ route('pelanggan.index') }}"
                           class="px-5 py-2 rounded-xl bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2 rounded-xl bg-red-700 text-white text-sm font-semibold hover:bg-red-800">
                            Simpan
                        </button>
                    </div>
                </form>

                {{-- Raw Text OCR (Toggle) --}}
                <div class="bg-gray-50 p-4 rounded-xl">
                    <details>
                        <summary class="cursor-pointer font-semibold text-gray-700 select-none">
                            Lihat Raw Text OCR (klik untuk buka/tutup)
                        </summary>

                        <div class="mt-3">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-xs text-gray-500">
                                    Raw OCR bisa panjang. Bagian ini opsional untuk pengecekan hasil.
                                </p>
                                <button type="button"
                                        onclick="navigator.clipboard.writeText(@js($dokumen->raw_text ?? ''))"
                                        class="text-xs px-3 py-1 rounded-lg bg-white border border-gray-200 hover:bg-gray-100">
                                    Copy Raw
                                </button>
                            </div>

                            <pre class="text-xs whitespace-pre-wrap bg-white border border-gray-200 rounded-xl p-3 max-h-72 overflow-auto">{{ $dokumen->raw_text }}</pre>
                        </div>
                    </details>
                </div>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: @json(session('error')),
        confirmButtonText: 'OK',
        confirmButtonColor: '#b91c1c'
    });
</script>
@endif

@if (session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: @json(session('success')),
        confirmButtonText: 'OK',
        confirmButtonColor: '#16a34a'
    });
</script>
@endif
</x-app-layout>