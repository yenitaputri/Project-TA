<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\DokumenKontrak;
use Illuminate\Support\Facades\Storage;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::select(
            'id',
            'nama_pelanggan',
            'no_kontrak',
            'awal_kontrak',
            'akhir_kontrak',
            'jangka_waktu',
            'pendapatan'
        );

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_pelanggan', 'like', '%' . $request->search . '%')
                  ->orWhere('no_kontrak', 'like', '%' . $request->search . '%');
            });
        }

        $perPage = (int) $request->get('per_page', 10);

        if (!in_array($perPage, [5, 10, 20, 30, 50])) {
            $perPage = 10;
        }

        $pelanggans = $query->latest()
                            ->paginate($perPage)
                            ->withQueryString();

        return view('pelanggan.index', compact('pelanggans'));
    }

    public function storeFromDokumen(Request $request, DokumenKontrak $dokumen)
    {
        $data = $request->validate([
            'no_kontrak' => 'nullable|string|max:80',
            'nama_pejabat_telkom' => 'nullable|string|max:255',
            'nama_pelanggan' => 'nullable|string|max:255',
            'nama_pic' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp_pic' => 'nullable|string|max:20',
            'layanan_pelanggan' => 'nullable|string|max:255',
            'awal_kontrak' => 'nullable|date',
            'akhir_kontrak' => 'nullable|date',
            'jangka_waktu' => 'nullable|string|max:255',
            'tanggal_ttd' => 'nullable|date',
            'pendapatan' => 'nullable|numeric',
        ]);

        $noKontrakBaru = $this->normalizeNomorKontrak($data['no_kontrak'] ?? null);

        if ($noKontrakBaru) {
            $duplikat = Pelanggan::all()->first(function ($pelanggan) use ($noKontrakBaru) {
                $noKontrakLama = $this->normalizeNomorKontrak($pelanggan->no_kontrak);
                return $noKontrakLama && $noKontrakLama === $noKontrakBaru;
            });

            if ($duplikat) {
                return redirect()->route('pelanggan.index')
                    ->with('error', 'Nomor kontrak "' . $data['no_kontrak'] . '" sudah terdaftar.');
            }
        }

        $pelanggan = Pelanggan::create($data);

        $dokumen->update([
            'pelanggan_id' => $pelanggan->id,
            'status' => 'confirmed',
            'hasil_ekstraksi' => $data,
        ]);

        return redirect()->route('pelanggan.index')
                         ->with('success', 'Data pelanggan berhasil disimpan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        return view('pelanggan.show', compact('pelanggan'));
    }

    public function downloadKontrak(Pelanggan $pelanggan)
    {
        $dokumen = DokumenKontrak::where('pelanggan_id', $pelanggan->id)
            ->latest()
            ->first();

        if (!$dokumen || !$dokumen->path_file || !Storage::disk('public')->exists($dokumen->path_file)) {
            return redirect()->back()->with('error', 'File kontrak tidak ditemukan.');
        }

        return Storage::disk('public')->download($dokumen->path_file, $dokumen->nama_file);
    }

    private function normalizeNomorKontrak(?string $nomor): ?string
    {
        if (!$nomor) {
            return null;
        }

        $nomor = strtoupper($nomor);
        $nomor = preg_replace('/\s+/', '', $nomor);
        $nomor = str_replace('\\', '/', $nomor);

        // Samakan variasi K.TEL, K TEL, K-TEL, KTEL
        $nomor = preg_replace('/^K[\.\-\s]?TEL/', 'KTEL', $nomor);

        // Buang karakter selain huruf, angka, slash, titik, strip
        $nomor = preg_replace('/[^A-Z0-9\/\.\-]/', '', $nomor);

        if (strlen($nomor) < 10 || !str_contains($nomor, '/')) {
            return null;
        }

        return $nomor;
    }
    
}