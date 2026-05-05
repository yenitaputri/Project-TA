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
                Data Pelanggan
            </h2>
        </div>

        <button type="button"
            class="px-5 py-2 bg-red-700 text-white rounded-xl shadow hover:bg-red-800 text-sm font-semibold"
            data-bs-toggle="modal"
            data-bs-target="#modalUpload">
            + Upload Dokumen
        </button>
    </div>
</x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-md p-6">

                @if(session('success'))
                    <div id="successAlert"
                         class="mb-4 p-3 rounded-xl bg-green-50 text-green-700 text-sm transition-opacity duration-500">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="GET" action="{{ route('pelanggan.index') }}"
                      class="flex justify-end mb-6">

                    <div class="flex items-center gap-2">
                        <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari nama / nomor kontrak..."
                               class="border border-gray-200 rounded-xl px-4 py-2 text-sm w-64">

                        <button type="submit"
                                class="px-4 py-2 bg-red-700 text-white rounded-xl text-sm font-semibold hover:bg-red-800">
                            Cari
                        </button>
                    </div>

                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">

                        <thead class="bg-red-700 text-white">
                            <tr>
                                <th class="px-4 py-3 text-center">No</th>
                                <th class="px-4 py-3">Nama Pelanggan</th>
                                <th class="px-4 py-3">Nomor Kontrak</th>
                                <th class="px-4 py-3">Awal Kontrak</th>
                                <th class="px-4 py-3">Akhir Kontrak</th>
                                <th class="px-4 py-3">Jangka Waktu</th>
                                <th class="px-4 py-3">Pendapatan</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                        @forelse ($pelanggans as $index => $p)

                            <tr class="hover:bg-gray-50">

                                <td class="px-4 py-3 text-center">
                                    {{ $pelanggans->firstItem() + $index }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $p->nama_pelanggan ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $p->no_kontrak ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $p->awal_kontrak
                                        ? \Carbon\Carbon::parse($p->awal_kontrak)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $p->akhir_kontrak
                                        ? \Carbon\Carbon::parse($p->akhir_kontrak)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $p->jangka_waktu ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ number_format($p->pendapatan ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-center flex justify-center items-center gap-2">

{{-- ICON DETAIL (MATA) --}}
<a href="{{ route('pelanggan.show', $p->id) }}"
   class="inline-flex items-center justify-center w-8 h-8 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300"
   title="Lihat Detail">

    <svg xmlns="http://www.w3.org/2000/svg"
         class="w-4 h-4"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor">

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M2.458 12C3.732 7.943 7.523 5 12 5
                 c4.477 0 8.268 2.943 9.542 7
                 -1.274 4.057-5.065 7-9.542 7
                 -4.477 0-8.268-2.943-9.542-7z"/>
    </svg>

</a>

{{-- ICON DOWNLOAD --}}
<a href="{{ route('pelanggan.download', $p->id) }}"
   class="inline-flex items-center justify-center w-8 h-8 bg-green-600 text-white rounded-lg hover:bg-green-700"
   title="Download Kontrak">

    <svg xmlns="http://www.w3.org/2000/svg"
         class="w-4 h-4"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor">

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 4v10m0 0l-4-4m4 4l4-4M4 20h16"/>
    </svg>

</a>

</td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8"
                                    class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data pelanggan.
                                    Upload dokumen terlebih dahulu.
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>
                </div>

                <div class="mt-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <form method="GET" action="{{ route('pelanggan.index') }}" class="flex items-center gap-2">
                        <input type="hidden" name="search" value="{{ request('search') }}">

                        <label for="per_page" class="text-sm text-gray-600 font-medium">
                            Rows per page:
                        </label>

                        <select name="per_page"
                                id="per_page"
                                onchange="this.form.submit()"
                                class="border border-gray-200 rounded-xl px-3 py-2 text-sm">
                            <option value="5" {{ request('per_page', 10) == 5 ? 'selected' : '' }}>5</option>
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page', 10) == 20 ? 'selected' : '' }}>20</option>
                            <option value="30" {{ request('per_page', 10) == 30 ? 'selected' : '' }}>30</option>
                            <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </form>

                    {{ $pelanggans->links() }}
                </div>

            </div>
        </div>
    </div>

    <!-- Modal Upload -->
    <div class="modal fade" id="modalUpload" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-3xl overflow-hidden">

                <div class="modal-header">
                    <h5 class="modal-title font-semibold">
                        Upload Dokumen Kontrak
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>
                </div>

                <form id="uploadForm"
                      method="POST"
                      action="{{ route('dokumen_kontrak.store') }}"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="modal-body">
                        <label class="text-sm font-medium">
                            Pilih File Kontrak
                        </label>

                        <input type="file"
                               name="dokumen"
                               class="mt-2 w-full border rounded-lg p-2"
                               required>

                        <p class="text-xs text-gray-500 mt-2">
                            Format .pdf Max 10MB
                        </p>
                    </div>

                    <div class="modal-footer">
                        <button type="button"
                                class="px-4 py-2 bg-gray-200 rounded-lg"
                                data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button id="submitUploadBtn"
                                type="submit"
                                class="px-4 py-2 bg-red-700 text-white rounded-lg hover:bg-red-800">
                            Upload
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay"
         class="fixed inset-0 hidden items-center justify-center bg-black/50"
         style="z-index: 2000;">

        <div class="w-full max-w-md mx-4 bg-white rounded-3xl shadow-2xl px-8 py-10 text-center">

            <div class="flex justify-center mb-6">
                <div class="relative w-20 h-20">
                    <div class="absolute inset-0 rounded-full border-[6px] border-red-100"></div>
                    <div class="absolute inset-0 rounded-full border-[6px] border-transparent border-t-red-700 border-r-red-500 animate-spin"></div>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-800 mb-2">
                Sistem sedang membaca dokumen...
            </h3>

            <p class="text-sm text-gray-500 mb-5">
                Mohon tunggu beberapa saat
            </p>

           <!-- Persentase -->
<div id="ocrPercent" class="text-2xl font-bold text-red-700 mb-2">
    1%
</div>

<!-- Progress bar -->
<div class="w-full h-2 bg-red-100 rounded-full mb-4">
    <div id="ocrProgressBar" class="h-2 bg-red-700 rounded-full" style="width:1%"></div>
</div>

<!-- Timer -->
<div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-50 text-red-700 font-semibold text-sm">
    <span>Waktu proses:</span>
    <span id="timer">0</span>
    <span>detik</span>
</div>
        </div>
    </div>

    <script>
        document.getElementById("uploadForm").addEventListener("submit", function () {
            const overlay = document.getElementById("loadingOverlay");
            const timer = document.getElementById("timer");
            const modalEl = document.getElementById("modalUpload");
            const submitBtn = document.getElementById("submitUploadBtn");

            submitBtn.disabled = true;
            submitBtn.classList.add("opacity-70", "cursor-not-allowed");

            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) {
                modalInstance.hide();
            }

            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';

            overlay.classList.remove("hidden");
            overlay.classList.add("flex");

            let seconds = 0;
let progress = 1;

const percentText = document.getElementById('ocrPercent');
const progressBar = document.getElementById('ocrProgressBar');

setInterval(function () {
    seconds++;
    timer.textContent = seconds;

    // progress simulasi
    if (progress < 95) {
        progress += Math.floor(Math.random() * 4) + 1;
    } else if (progress < 99) {
        progress += 1;
    }

    if (progress > 99) progress = 99;

    percentText.textContent = progress + '%';
    progressBar.style.width = progress + '%';

}, 1000);
        });
    </script>

    <script>
        const successAlert = document.getElementById('successAlert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.classList.add('opacity-0');

                setTimeout(() => {
                    successAlert.remove();
                }, 500);
            }, 2000);
        }
    </script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: '{{ session('error') }}',
        confirmButtonColor: '#b91c1c'
    });
</script>
@endif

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