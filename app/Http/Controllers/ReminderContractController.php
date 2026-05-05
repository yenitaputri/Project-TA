<?php

namespace App\Http\Controllers;

use App\Mail\ReminderContractMail;
use App\Models\Pelanggan;
use App\Models\ReminderLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator; // ✅ WAJIB

class ReminderContractController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $search = $request->search;

        // ✅ tambahan pagination
        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);

        $collection = Pelanggan::with('reminderLogs')
            ->whereNotNull('akhir_kontrak')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_pelanggan', 'like', '%' . $search . '%')
                      ->orWhere('no_kontrak', 'like', '%' . $search . '%');
                });
            })
            ->get()
            ->map(function ($customer) use ($today) {
                $akhirKontrak = Carbon::parse($customer->akhir_kontrak);
                $sisaHari = $today->diffInDays($akhirKontrak, false);

                if ($sisaHari > 90) {
                    return null;
                }

                $kategori = $this->getReminderCategory($sisaHari);

                $lastLog = $customer->reminderLogs
                    ->where('kategori_reminder', $kategori)
                    ->sortByDesc('created_at')
                    ->first();

                return (object) [
                    'id' => $customer->id,
                    'nama_pelanggan' => $customer->nama_pelanggan,
                    'no_kontrak' => $customer->no_kontrak,
                    'sisa_hari' => $sisaHari,
                    'kategori_reminder' => $kategori,
                    'status' => $lastLog ? $lastLog->status : 'pending',
                ];
            })
            ->filter()
            ->values();

        // ✅ INI YANG FIX ERROR KAMU
        $customers = new LengthAwarePaginator(
            $collection->forPage($page, $perPage),
            $collection->count(),
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query()
            ]
        );

        return view('reminder-kontrak.index', compact('customers', 'search'));
    }

    public function generateLogs()
    {
        $today = Carbon::today();
        $inserted = 0;

        $customers = Pelanggan::whereNotNull('akhir_kontrak')->get();

        foreach ($customers as $customer) {
            $akhirKontrak = Carbon::parse($customer->akhir_kontrak);
            $sisaHari = $today->diffInDays($akhirKontrak, false);

            if ($sisaHari > 90) {
                continue;
            }

            $kategori = $this->getReminderCategory($sisaHari);

            if (!$kategori || $kategori === 'expired') {
                continue;
            }

            $logsCount = ReminderLog::where('customer_id', $customer->id)
    ->where('kategori_reminder', $kategori)
    ->count();

//  khusus 1 bulan harus 2x
$limit = ($kategori === '1 bulan') ? 2 : 1;

if ($logsCount < $limit) {
    ReminderLog::create([
        'customer_id' => $customer->id,
        'kategori_reminder' => $kategori,
        'sent_at' => null,
        'status' => 'pending',
    ]);

    $inserted++;
}
        }

        return redirect()
            ->route('reminder-kontrak.index')
            ->with('success', "Berhasil generate {$inserted} log reminder.");
    }

    public function sendPendingEmails()
    {
        $logs = ReminderLog::with('pelanggan')
            ->where('status', 'pending')
            ->get();

        $emails = User::pluck('email')->filter()->unique()->values();

        $sent = 0;
        $failed = 0;

        foreach ($logs as $log) {
            if (!$log->pelanggan) {
                continue;
            }

            $today = Carbon::today();
            $akhirKontrak = Carbon::parse($log->pelanggan->akhir_kontrak);
            $sisaHari = $today->diffInDays($akhirKontrak, false);

            $customer = (object) [
                'nama_pelanggan' => $log->pelanggan->nama_pelanggan,
                'no_kontrak' => $log->pelanggan->no_kontrak,
                'sisa_hari' => $sisaHari,
                'kategori_reminder' => $log->kategori_reminder,
            ];

            try {
                foreach ($emails as $email) {
                    Mail::to($email)->send(new ReminderContractMail($customer));
                }

                $log->update([
                    'status' => 'sudah dikirim',
                    'sent_at' => now(),
                ]);

                $sent++;
            } catch (\Exception $e) {
                $log->update([
                    'status' => 'gagal',
                ]);

                $failed++;
            }
        }

        return redirect()
            ->route('reminder-kontrak.index')
            ->with('success', "Email berhasil dikirim: {$sent}, gagal: {$failed}");
    }

    private function getReminderCategory($sisaHari)
    {
        if ($sisaHari <= 0) {
            return 'expired';
        } elseif ($sisaHari <= 30) {
            return '1 bulan';
        } elseif ($sisaHari <= 60) {
            return '2 bulan';
        } elseif ($sisaHari <= 90) {
            return '3 bulan';
        }

        return null;
    }
}