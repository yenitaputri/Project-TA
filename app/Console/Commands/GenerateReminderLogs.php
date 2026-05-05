<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pelanggan;
use App\Models\ReminderLog;
use Carbon\Carbon;

class GenerateReminderLogs extends Command
{
    protected $signature = 'reminder:generate-logs';
    protected $description = 'Generate reminder logs for contracts nearing expiration';

    public function handle()
    {
        $today = Carbon::today();
        $inserted = 0;

        $customers = Pelanggan::whereNotNull('akhir_kontrak')->get();

        foreach ($customers as $customer) {
            $akhirKontrak = Carbon::parse($customer->akhir_kontrak);
            $sisaHari = $today->diffInDays($akhirKontrak, false);

            $kategori = $this->getReminderCategory($sisaHari);

            if (!$kategori) {
                continue;
            }

            $exists = ReminderLog::where('customer_id', $customer->id)
                ->where('kategori_reminder', $kategori)
                ->exists();

            if (!$exists) {
                ReminderLog::create([
                    'customer_id' => $customer->id,
                    'kategori_reminder' => $kategori,
                    'sent_at' => null,
                    'status' => 'pending',
                ]);

                $inserted++;

                $this->info("Reminder dibuat untuk {$customer->nama_pelanggan} - {$kategori}");
            }
        }

        $this->info("Berhasil generate {$inserted} reminder log.");
        return Command::SUCCESS;
    }

    private function getReminderCategory($sisaHari)
    {
        if ($sisaHari === 90) {
            return '3 bulan';
        }

        if ($sisaHari === 60) {
            return '2 bulan';
        }

        if ($sisaHari === 30) {
            return '1 bulan';
        }

        return null;
    }
}