<?php

namespace App\Http\Controllers;

use App\Models\DokumenKontrak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use App\Services\KontrakExtractor;

class DokumenKontrakController extends Controller
{
    public function store(Request $request)
    {
        set_time_limit(600);
        ini_set('max_execution_time', '600');

        $validated = $request->validate([
            'dokumen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $file = $validated['dokumen'];
        $path = $file->store('dokumen_kontrak', 'public');

        $dok = DokumenKontrak::create([
            'pelanggan_id' => null,
            'nama_file' => $file->getClientOriginalName(),
            'path_file' => $path,
            'ukuran_file' => $file->getSize(),
            'mime' => $file->getMimeType(),
            'status' => 'processing',
        ]);

        $absPath = Storage::disk('public')->path($path);

        $python = 'C:\Users\User\AppData\Local\Programs\Python\Python312\python.exe';

        $process = new Process([
            $python,
            base_path('python/ocr.py'),
            $absPath
        ]);

        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful()) {
            $dok->update([
                'status' => 'failed',
                'error_message' => $process->getErrorOutput() ?: 'OCR gagal',
            ]);

            return redirect()->route('pelanggan.index')
                ->with('error', 'Upload berhasil, tapi OCR gagal: ' . $dok->error_message);
        }

        $out = trim($process->getOutput());
        $json = json_decode($out, true);

        if (!$json || empty($json['ok'])) {
            $dok->update([
                'status' => 'failed',
                'error_message' => $json['error'] ?? 'Output OCR tidak valid',
            ]);

            return redirect()->route('pelanggan.index')
                ->with('error', 'Upload berhasil, tapi OCR gagal.');
        }

        $rawText = $json['text'] ?? '';
        $layanan = $json['layanan'] ?? [];

        $hasil = KontrakExtractor::extract($rawText);

        $filled = collect($hasil)->filter(function ($value) {
            return !is_null($value) && $value !== '';
        })->count();

        if ($filled < 2) {
            $dok->update([
                'status' => 'failed',
                'error_message' => 'Data tidak valid dari OCR',
            ]);

            return redirect()->route('pelanggan.index')
                ->with('error', 'Gagal mengekstrak data. Pastikan dokumen yang diunggah adalah dokumen kontrak berlangganan.');
        }

        // Kolom layanan dipaksa dari hasil OCR crop kolom layanan.
        // Jika OCR crop masih menghasilkan teks panjang, tetap dibersihkan agar hanya menjadi nama layanan.
        $layananBersih = $this->cleanLayananFromOcr($layanan);

        if (!$layananBersih) {
            $layananBersih = $this->cleanLayananText($hasil['layanan_pelanggan'] ?? null);
        }

        $hasil['layanan_pelanggan'] = $layananBersih;

        $hasil['nama_pic'] = $this->extractNamaPicPelanggan($rawText)
            ?? ($hasil['nama_pic'] ?? null);

        $dok->update([
            'raw_text' => $rawText,
            'hasil_ekstraksi' => $hasil,
            'status' => 'extracted',
            'error_message' => null,
        ]);

        return redirect()->route('dokumen_kontrak.review', $dok->id);
    }

    public function review(DokumenKontrak $dokumen)
    {
        $data = $dokumen->hasil_ekstraksi ?? [];
        return view('pelanggan.review', compact('dokumen', 'data'));
    }

    private function extractNamaPicPelanggan(string $rawText): ?string
    {
        $text = preg_replace('/\s+/', ' ', $rawText);

        if (preg_match('/PELANGGAN\s+Nama\s+(.+?)\s+Nama\s+Jabatan/si', $text, $m)) {
            $nama = trim($m[1]);
            $nama = preg_replace('/[^A-Za-z\s\.\'-]/', ' ', $nama);
            $nama = preg_replace('/\s+/', ' ', $nama);
            $nama = trim($nama);

            return $nama ?: null;
        }

        return null;
    }

    private function cleanLayananFromOcr(array $layanan): ?string
    {
        if (empty($layanan)) {
            return null;
        }

        return $this->cleanLayananText(implode(' ', $layanan));
    }

    private function cleanLayananText(?string $text): ?string
    {
        if (!$text) {
            return null;
        }

        $text = strtolower($text);

        $hasil = [];

        if (str_contains($text, 'indibiz') || str_contains($text, 'ndibiz') || str_contains($text, 'indi biz')) {
            $hasil[] = 'IndiBiz';
        }

        if (str_contains($text, 'astinet') || str_contains($text, 'asti net')) {
            $hasil[] = 'AstiNet';
        }

        if (str_contains($text, 'hsi') || str_contains($text, 'his')) {
            $hasil[] = 'HSI';
        }

        if (str_contains($text, 'antarez') || str_contains($text, 'antares')) {
            $hasil[] = 'Antarez';
        }

        if (str_contains($text, 'vpn')) {
            $hasil[] = 'VPN';
        }

        if (str_contains($text, 'ip transit')) {
            $hasil[] = 'IP Transit';
        }

        if (str_contains($text, 'metro')) {
            $hasil[] = 'Metro';
        }

        if (str_contains($text, 'wifi') || str_contains($text, 'wi fi')) {
            $hasil[] = 'WiFi';
        }

        $hasil = array_unique($hasil);

        return !empty($hasil) ? implode(', ', $hasil) : null;
    }
}