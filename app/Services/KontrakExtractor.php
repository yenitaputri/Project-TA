<?php

namespace App\Services;

use DateTime;

class KontrakExtractor
{
    public static function extract(string $raw): array
    {
        // normalisasi dasar
        $raw = str_replace("\r", "", $raw);
        $raw = preg_replace("/[ \t]+/", " ", $raw);

        $pages = self::splitPages($raw);
        $page1 = $pages[1] ?? $raw;
        $page2 = $pages[2] ?? $raw;

        $get = function(string $pattern, string $text, int $group = 1) {
            if (!preg_match($pattern, $text, $m)) return null;
            return isset($m[$group]) ? trim($m[$group]) : null;
        };

        // =========================
        // NO KONTRAK / AMANDEMEN
        // =========================
        $noKontrak = self::extractNoKontrak($raw);

        // =========================
        // Nama pelanggan + alamat
        // =========================
        $namaPelanggan = $get('/Identitas\s+Perusahaan\/Institusi.*?\nNama\s+([^\n]+)/is', $raw);
        $alamat = $get('/Identitas\s+Perusahaan\/Institusi.*?\nAlamat\s+([^\n]+)/is', $raw);

        // =========================
        // Nama pejabat Telkom
        // =========================
        $namaPejabatTelkom = $get('/Diwakili\s+secara\s+sah\s+oleh\s*:\s*\nNama\s+([^\n]+)/i', $raw);

        // =========================
        // LAYANAN (mapping keyword / parameter)
        // =========================
        $layanan = null;

        // prioritas cari dari page 1
        $layanan = self::detectLayanan($page1);

        // fallback ke page 2
        if (!$layanan && isset($pages[2])) {
            $layanan = self::detectLayanan($pages[2]);
        }

        // fallback ke seluruh raw text
        if (!$layanan) {
            $layanan = self::detectLayanan($raw);
        }

        // =========================
        // AWAL/AKHIR KONTRAK
        // =========================
        $awalIndo = $get('/sejak\s+tanggal\s+(\d{1,2}\s+[A-Za-z]+\s+\d{4})/i', $raw);
        $akhirIndo = $get('/sampai\s+dengan\s+tanggal\s+(\d{1,2}\s+[A-Za-z]+\s+\d{4})/i', $raw);

        $awal = self::toDateYmd($awalIndo);
        $akhir = self::toDateYmd($akhirIndo);

        $jangkaWaktu = null;
        if ($awal && $akhir) $jangkaWaktu = self::diffYearsLabel($awal, $akhir);

        $ttdIndo = $get('/\b[A-Za-z]{3,}\s*,\s*(\d{1,2}\s+[A-Za-z]+\s+\d{4})/i', $raw);
        $tanggalTtd = self::toDateYmd($ttdIndo);

        // =========================
        // PIC & NO HP PIC
        // PRIORITAS dari blok PELANGGAN halaman 2
        // =========================
        $namaPic = null;
        $noHpPic = null;

        $blokPelanggan = null;

        if (preg_match('/\bPELANGGAN\b([\s\S]{0,2500})/i', $page2, $m)) {
            $blokPelanggan = $m[1];
            $blokPelanggan = preg_split('/\n\s*8\.\s*LAIN|\n\s*LAIN\-LAIN|\n\s*RINCIAN\s+LAYANAN|\n\s*3\.\s*LAYANAN/i', $blokPelanggan)[0];
        }

        if ($blokPelanggan) {
            $blokPelanggan = str_replace("\r", "", $blokPelanggan);
            $flatPelanggan = preg_replace('/[ \t]+/', ' ', $blokPelanggan);
            $flatPelanggan = preg_replace("/\n+/", "\n", $flatPelanggan);

            // Nama PIC
            if (preg_match('/Nama\s+([A-Z][A-Z \.\'\-]{3,}?)\s+Nama\s*:/i', $flatPelanggan, $mx)) {
                $namaPic = trim($mx[1]);
            }

            if (!$namaPic && preg_match('/Nama\s+([A-Z][A-Z \.\'\-]{3,}?)\s+Jabatan/i', $flatPelanggan, $mx)) {
                $namaPic = trim($mx[1]);
            }

            if (!$namaPic && preg_match('/Nama\s*\n\s*([A-Z][A-Z \.\'\-]{3,})/i', $blokPelanggan, $mx)) {
                $namaPic = trim($mx[1]);
            }

            // buang kalau ternyata yang tertangkap jabatan
            if ($namaPic && preg_match('/\b(JABATAN|ACCOUNT MANAGER|BENDAHARA|KEPALA SEKOLAH)\b/i', $namaPic)) {
                $namaPic = null;
            }

            // No HP PIC dari Telepon/GSM
            if (preg_match('/Telepon\/GSM\s*\*?\)?\s*([0-9]{10,15})\s+Telepon\/GSM/i', $flatPelanggan, $mx)) {
                $noHpPic = trim($mx[1]);
            }

            if (!$noHpPic && preg_match('/Telepon\/GSM\s*\*?\)?\s*([0-9]{10,15})/i', $flatPelanggan, $mx)) {
                $noHpPic = trim($mx[1]);
            }

            if (!$noHpPic && preg_match('/Telepon\/GSM\s*\*?\)?\s*\n\s*([0-9]{10,15})/i', $blokPelanggan, $mx)) {
                $noHpPic = trim($mx[1]);
            }

            $noHpPic = self::normalizePhone($noHpPic);
        }

        // fallback kalau dari blok pelanggan benar-benar gagal
        if (!$namaPic && !$noHpPic) {
            [$n2, $h2] = self::extractPicFromRincian($page2);
            if ($n2) $namaPic = $n2;
            if ($h2) $noHpPic = $h2;
        }

        if ((!$namaPic || !$noHpPic) && isset($pages[3])) {
            [$n3, $h3] = self::extractPicFromRincian($pages[3]);
            if (!$namaPic && $n3) $namaPic = $n3;
            if (!$noHpPic && $h3) $noHpPic = $h3;
        }

        if ((!$namaPic || !$noHpPic)) {
            [$nAll, $hAll] = self::extractPicFromRincian($raw);
            if (!$namaPic && $nAll) $namaPic = $nAll;
            if (!$noHpPic && $hAll) $noHpPic = $hAll;
        }

        $noHpPic = self::normalizePhone($noHpPic);

        $pendapatan = null;

        // prioritas 1: ambil dari label "Biaya Langganan Bulanan"
        $bulanan = $get('/Biaya\s+Langganan\s+Bulanan\s*([0-9\.\,]+)/i', $raw);
        if ($bulanan) {
            $pendapatan = self::toNumber($bulanan);
        }

        // prioritas 2: ambil dari tabel rincian kolom "Bulanan" baris "Jumlah"
        if ($pendapatan === null) {
            if (preg_match('/Jumlah\s+([0-9]{1,3}(?:\.[0-9]{3})+)\s*$/mi', $raw, $m)) {
                $pendapatan = self::toNumber($m[1]);
            }
        }

        // prioritas 3: fallback dari blok BIAYA-BIAYA
        if ($pendapatan === null) {
            if (preg_match('/BIAYA\-BIAYA\s*\(Rupiah\).*?Biaya\s+Langganan\s+Bulanan\s*([0-9]{1,3}(?:\.[0-9]{3})+)/is', $raw, $m)) {
                $pendapatan = self::toNumber($m[1]);
            }
        }

        return [
            'no_kontrak' => $noKontrak,
            'nama_pejabat_telkom' => $namaPejabatTelkom,
            'nama_pelanggan' => $namaPelanggan,
            'nama_pic' => $namaPic,
            'alamat' => $alamat,
            'no_hp_pic' => $noHpPic,
            'layanan_pelanggan' => $layanan,
            'awal_kontrak' => $awal,
            'akhir_kontrak' => $akhir,
            'jangka_waktu' => $jangkaWaktu,
            'tanggal_ttd' => $tanggalTtd,
            'pendapatan' => $pendapatan,
        ];
    }

    private static function extractNoKontrak(string $raw): ?string
{
    $flatRaw = preg_replace('/\s+/', ' ', $raw);
    $flatRaw = trim($flatRaw);

    $normalizeNomor = function (?string $nomor): ?string {
        if (!$nomor) return null;

        $nomor = trim($nomor);

        // rapikan spasi
        $nomor = preg_replace('/\s+/', ' ', $nomor);

        // rapikan separator, tapi JANGAN ubah K.TEL jadi KTEL
        $nomor = preg_replace('/\s*\/\s*/', '/', $nomor);
        $nomor = preg_replace('/\s*-\s*/', '-', $nomor);

        // rapikan token umum
        $nomor = preg_replace('/HK\.\s*/i', 'HK.', $nomor);
        $nomor = preg_replace('/T3W-\s*/i', 'T3W-', $nomor);

        return trim($nomor);
    };

    // support KTEL / K.TEL / KTel, tapi hasil dikembalikan sesuai aslinya
    $polaNomor = '/K\s*\.?\s*TEL\s*\d[\w\s\.\/-]{5,140}?\/\s*\d{4}/i';

    preg_match_all($polaNomor, $flatRaw, $allMatches);
    $nomorList = $allMatches[0] ?? [];
    $nomorList = array_values(array_unique(array_filter(array_map($normalizeNomor, $nomorList))));

    $isAmandemen = preg_match('/\bAMANDEMEN\b/i', $flatRaw);

    // =========================
    // KHUSUS AMANDEMEN
    // =========================
    if ($isAmandemen) {
        // prioritas 1: setelah label Nomor Amandemen
        if (preg_match('/Nomor\s+Amandemen\s*(K\s*\.?\s*TEL\s*\d[\w\s\.\/-]{5,140}?\/\s*\d{4})/i', $flatRaw, $m)) {
            return $normalizeNomor($m[1]);
        }

        // prioritas 2: kandidat pertama
        if (!empty($nomorList[0])) {
            return $nomorList[0];
        }

        return null;
    }

    // =========================
    // KONTRAK BIASA
    // =========================
    if (preg_match('/Nomor\s+Kontrak\s*(K\s*\.?\s*TEL\s*\d[\w\s\.\/-]{5,140}?\/\s*\d{4})/i', $flatRaw, $m)) {
        return $normalizeNomor($m[1]);
    }

    if (preg_match('/Nomor\s+ID\s+Pelanggan.*?Nomor\s+Kontrak\s*(K\s*\.?\s*TEL\s*\d[\w\s\.\/-]{5,140}?\/\s*\d{4})/i', $flatRaw, $m)) {
        return $normalizeNomor($m[1]);
    }

    if (!empty($nomorList[0])) {
        return $nomorList[0];
    }

    return null;
}
    private static function extractPicFromRincian(string $text): array
    {
        if (!preg_match('/Rincian\s+Layan\w*\s*\n?([\s\S]{0,7000})/i', $text, $m)) {
            return [null, null];
        }

        $block = $m[1];
        $block = preg_split('/\n\s*4\.\s*PENDAPATAN|\n\s*PENDAPATAN\-PENDAPATAN|\n\s*5\.\s*TATA|\n\s*Jumlah\b/i', $block)[0];

        $block = str_replace("\r", "", $block);
        $block = preg_replace('/[ \t]+/', ' ', $block);
        $flat  = preg_replace("/\n+/", "\n", $block);

        $normName = function(string $s): string {
            $s = trim($s);
            $s = preg_replace('/\s{2,}/', ' ', $s);
            $s = preg_replace('/[^A-Za-z \'\.\-]/', '', $s);
            return trim($s);
        };

        $namaPic = null;

        if (preg_match('/\|\s*([A-Za-z][A-Za-z \'\.\-]{1,40})\b/', $flat, $mm)) {
            $cand = $normName($mm[1]);
            if ($cand && !preg_match('/^(No|Layanan|Paket|Lokasi|Alamat|Instalasi|Bulanan|Pendapatan|Keterangan|PIC|Lebar|Pita)$/i', $cand)) {
                $namaPic = $cand;
            }
        }

        $phones = [];
        $bestPair = null;

        if (preg_match_all('/\b(\+?\d{2,13})\s*(?:\/|\|)\s*([A-Za-z][A-Za-z \'\.\-]{2,60})/m', $flat, $pairs, PREG_SET_ORDER)) {
            $bestScore = -1;
            foreach ($pairs as $p) {
                $num  = self::normalizePhone($p[1]);
                $name = $normName($p[2]);
                if (!$name) continue;

                $words = preg_split('/\s+/', $name);
                if (count($words) < 2) continue;

                $score = 0;
                if ($num && preg_match('/^\+62/', $num)) $score += 10;
                if ($num && preg_match('/^\d{8,13}$/', $num)) $score += 2;
                $score += min(strlen(preg_replace('/\D/', '', (string)$num)), 13);

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestPair = [$name, $num];
                }
            }
            if ($bestPair) {
                $namaPic = $namaPic ?? $bestPair[0];
                if ($bestPair[1]) $phones[] = $bestPair[1];
            }
        }

        $lines = array_values(array_filter(array_map('trim', explode("\n", $flat)), fn($x) => $x !== ''));

        for ($i = 0; $i < count($lines); $i++) {
            $ln = $lines[$i];

            if (preg_match('/(\+62|62|08)\s*[\d\-\s]{2,}/', $ln)) {
                $acc = $ln;
                for ($k = 1; $k <= 4; $k++) {
                    $next = $lines[$i + $k] ?? null;
                    if (!$next) break;

                    if (preg_match('/\d{2,}/', $next) && !preg_match('/[A-Za-z]/', $next)) {
                        $acc .= ' ' . $next;
                    } else {
                        break;
                    }
                }
                $phones[] = $acc;
            }
        }

        if (preg_match_all('/\b\d{8,13}\b/', $flat, $nn)) {
            foreach ($nn[0] as $x) $phones[] = $x;
        }

        $noHpPic = self::pickBestPhone($phones);

        if (!$namaPic && $noHpPic) {
            $digits = preg_replace('/\D/', '', $noHpPic);
            if ($digits !== '') {
                $pos = strpos($flat, $digits);
                if ($pos !== false) {
                    $after = substr($flat, $pos + strlen($digits), 100);
                    if (preg_match('/([A-Za-z][A-Za-z \'\.\-]{2,60})/', $after, $nm)) {
                        $nm2 = $normName($nm[1]);
                        $words = preg_split('/\s+/', $nm2);
                        if ($nm2 && count($words) >= 2) $namaPic = $nm2;
                    }
                }
            }
        }

        return [$namaPic, $noHpPic];
    }

    private static function mergeBrokenLines(array $lines): array
    {
        $out = [];

        for ($i = 0; $i < count($lines); $i++) {
            $cur = trim($lines[$i]);
            if ($cur === '') continue;

            if (preg_match('/^(No|Layanan|Paket|Alamat|PIC|Lokasi|PENDAPATAN|Bulanan|Instalasi|Keterangan|Jumlah)$/i', $cur)) {
                continue;
            }

            while (true) {
                $next = $lines[$i + 1] ?? null;
                if (!$next) break;

                $next = trim($next);
                if ($next === '') break;

                if (preg_match('/^(No|Layanan|Paket|Alamat|PIC|Lokasi|Pendapatan|Bulanan|Instalasi|Keterangan|Jumlah)$/i', $next)) break;
                if (preg_match('/^\d+$/', $next)) break;
                if (preg_match('/^\d{1,3}(?:\.\d{3})+(?:,\d+)?$/', $next)) break;
                if (preg_match('/^(PENDAPATAN|TATA\s+CARA\s+PEMBAYARAN|LAIN\-LAIN|PENUTUP)$/i', $next)) break;

                if (
                    mb_strlen($next) <= 25 ||
                    preg_match('/^(Reguler|Dedicated|Corporate|Bisnis|Indibiz|Internet|VPN|Metro|Ethernet|AstiNet|HSI|Antares|Eazy|Up\s*to|Mbps|Gbps|Paket)$/i', $next)
                ) {
                    $cur .= ' ' . $next;
                    $i++;
                    continue;
                }

                break;
            }

            $cur = preg_replace('/\s{2,}/', ' ', $cur);
            $out[] = trim($cur);
        }

        return array_values(array_unique($out));
    }

    private static function detectLayanan(string $text): ?string
    {
        $text = str_replace("\r", "", $text);
        $text = strtolower($text);

        $text = preg_replace('/[^a-z0-9\+\n\/\-\.\s]/', ' ', $text);
        $text = preg_replace('/\s+/', ' ', $text);

        $hasil = [];

        // kombinasi layanan
        if (
            self::containsAny($text, ['hsi']) &&
            self::containsAny($text, ['antares', 'antar', 'anta']) &&
            self::containsAny($text, ['eazy', 'easy', 'eazi'])
        ) {
            $hasil[] = 'HSI + Antares Eazy';
        } else {
            // AstiNet / AstiNet Reguler
            if (self::containsAny($text, ['astinet', 'asti net', 'ast', 'asti'])) {
                if (self::containsAny($text, ['reguler', 'regular', 'reg'])) {
                    $hasil[] = 'AstiNet Reguler';
                } else {
                    $hasil[] = 'AstiNet';
                }
            }

            if (self::containsAny($text, ['hsi'])) {
                $hasil[] = 'HSI';
            }

            if (self::containsAny($text, ['antares', 'antar', 'anta'])) {
                $hasil[] = 'Antares';
            }

            if (self::containsAny($text, ['eazy', 'easy', 'eazi'])) {
                $hasil[] = 'Eazy';
            }

            if (
                self::containsAny($text, ['indibiz', 'indibis', 'indibi']) ||
                self::containsAny($text, ['ebis', 'e bis', 'ebiz'])
            ) {
                $hasil[] = 'Indibiz EBIS';
            }

            if (self::containsAny($text, ['vpn'])) {
                $hasil[] = 'VPN';
            }

            if (self::containsAny($text, ['metro'])) {
                $hasil[] = 'Metro';
            }

            if (self::containsAny($text, ['ethernet', 'ether'])) {
                $hasil[] = 'Ethernet';
            }

            if (self::containsAny($text, ['internet'])) {
                $hasil[] = 'Internet';
            }
        }

        if (empty($hasil)) {
            return null;
        }

        $hasil = array_values(array_unique($hasil));
        return implode(' | ', $hasil);
    }

    private static function containsAny(string $text, array $keywords): bool
    {
        foreach ($keywords as $kw) {
            if ($kw !== '' && str_contains($text, strtolower($kw))) {
                return true;
            }
        }
        return false;
    }

    private static function normalizePhone(?string $rawPhone): ?string
    {
        if (!$rawPhone) return null;

        $p = preg_replace('/[^\d\+]/', '', $rawPhone);
        $p = trim($p);

        if ($p === '') return null;

        if (substr_count($p, '+') > 1) {
            $p = '+' . preg_replace('/\+/', '', $p);
        }

        if (preg_match('/^08\d{7,13}$/', $p)) {
            return '+62' . substr($p, 1);
        }

        if (preg_match('/^62\d{7,13}$/', $p)) {
            return '+' . $p;
        }

        if (preg_match('/^\+62\d{7,13}$/', $p)) {
            return $p;
        }

        $digits = preg_replace('/\D/', '', $p);
        if (preg_match('/^\d{8,13}$/', $digits)) {
            return $digits;
        }

        return null;
    }

    private static function pickBestPhone(array $candidates): ?string
    {
        $best = null;
        $bestScore = -1;

        foreach ($candidates as $c) {
            $p = self::normalizePhone($c);
            if (!$p) continue;

            $score = 0;

            if (preg_match('/^\+62/', $p)) $score += 100;
            if (preg_match('/^\d{8,13}$/', $p)) $score += 10;

            $digitsLen = strlen(preg_replace('/\D/', '', $p));
            $score += min($digitsLen, 15);

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $p;
            }
        }

        return $best;
    }

    private static function splitPages(string $raw): array
    {
        $out = [];
        $current = 0;

        $lines = preg_split("/\n/", $raw);
        foreach ($lines as $ln) {
            if (preg_match('/=+\s*PAGE\s+(\d+)\s*=+/i', $ln, $m)) {
                $current = (int) $m[1];
                if (!isset($out[$current])) $out[$current] = '';
                continue;
            }
            if (!isset($out[$current])) $out[$current] = '';
            $out[$current] .= $ln . "\n";
        }

        return $out;
    }

    private static function toNumber(?string $s): ?float
    {
        if (!$s) return null;
        $s = preg_replace('/[^0-9\.,]/', '', $s);
        $s = str_replace('.', '', $s);
        $s = str_replace(',', '.', $s);
        return is_numeric($s) ? (float) $s : null;
    }

    private static function toDateYmd(?string $indoDate): ?string
    {
        if (!$indoDate) return null;

        $map = [
            'januari' => '01', 'februari' => '02', 'maret' => '03', 'april' => '04',
            'mei' => '05', 'juni' => '06', 'juli' => '07', 'agustus' => '08',
            'september' => '09', 'oktober' => '10', 'november' => '11', 'desember' => '12',
        ];

        $indoDate = trim($indoDate);
        if (!preg_match('/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/', $indoDate, $m)) return null;

        $d = str_pad($m[1], 2, '0', STR_PAD_LEFT);
        $mon = strtolower($m[2]);
        $y = $m[3];

        $mm = $map[$mon] ?? null;
        if (!$mm) return null;

        return $y . '-' . $mm . '-' . $d;
    }

    private static function diffYearsLabel(string $startYmd, string $endYmd): string
    {
        $start = DateTime::createFromFormat('Y-m-d', $startYmd);
        $end = DateTime::createFromFormat('Y-m-d', $endYmd);

        if (!$start || !$end) return '';

        $diff = $start->diff($end);

        $years = (int) $diff->y;
        if ($diff->m > 0 || $diff->d > 0) $years++;
        if ($years <= 0) $years = 1;

        return $years . ' tahun';
    }
}