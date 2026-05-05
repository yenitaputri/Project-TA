<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\ReminderLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        // ambil input filter
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $query = Pelanggan::whereNotNull('akhir_kontrak');

        if ($startDate && $endDate) {
            $query->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('awal_kontrak', [$startDate, $endDate])
                  ->orWhereBetween('akhir_kontrak', [$startDate, $endDate])
                  ->orWhere(function ($q2) use ($startDate, $endDate) {
                      $q2->where('awal_kontrak', '<=', $startDate)
                         ->where('akhir_kontrak', '>=', $endDate);
                  });
            });
        }

        // Card summary
        $totalPelanggan = (clone $query)->count();

        $kontrakAktif = (clone $query)
            ->whereDate('akhir_kontrak', '>=', $today)
            ->count();

        $totalPendapatan = (clone $query)
            ->whereDate('akhir_kontrak', '>=', $today)
            ->sum('pendapatan');

        // Top 5 kontrak aktif
        $top = (clone $query)
            ->whereNotNull('pendapatan')
            ->whereDate('akhir_kontrak', '>=', $today)
            ->orderByDesc('pendapatan')
            ->take(5)
            ->get(['nama_pelanggan', 'pendapatan'])
            ->map(function ($item) {
                return [
                    'name' => $item->nama_pelanggan,
                    'value' => (float) $item->pendapatan,
                ];
            })
            ->toArray();

        // Hampir habis
        $exp = (clone $query)
            ->get()
            ->map(function ($item) use ($today) {
                $days = $today->diffInDays(Carbon::parse($item->akhir_kontrak), false);

                if ($days <= 0 || $days > 90) {
                    return null;
                }

                return [
                    'name' => $item->nama_pelanggan,
                    'days' => $days,
                ];
            })
            ->filter()
            ->sortBy('days')
            ->values()
            ->take(12)
            ->toArray();

        // Log
        $logs = ReminderLog::with('pelanggan')
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($log) {
                return [
                    'tanggal' => Carbon::parse($log->created_at)->translatedFormat('d F Y'),
                    'kategori' => $log->kategori_reminder,
                    'pelanggan' => optional($log->pelanggan)->nama_pelanggan ?? '-',
                    'status' => $log->status,
                ];
            });

        return view('dashboard', compact(
            'totalPelanggan',
            'kontrakAktif',
            'totalPendapatan',
            'top',
            'exp',
            'logs',
            'startDate',
            'endDate'
        ));
    }
}