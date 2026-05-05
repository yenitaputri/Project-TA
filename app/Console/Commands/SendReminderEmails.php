<?php

namespace App\Console\Commands;

use App\Mail\ReminderContractMail;
use App\Models\ReminderLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendReminderEmails extends Command
{
    protected $signature = 'reminder:send-emails';
    protected $description = 'Send reminder emails for pending logs';

    public function handle()
    {
        $logs = ReminderLog::with('pelanggan')
            ->where('status', 'pending')
            ->get();

        $emails = User::pluck('email')
            ->filter()
            ->unique()
            ->values();

        $this->info('Jumlah log pending: ' . $logs->count());
        $this->info('Jumlah email tujuan: ' . $emails->count());

        if ($logs->count() === 0) {
            $this->warn('Tidak ada reminder dengan status pending.');
            return Command::SUCCESS;
        }

        if ($emails->count() === 0) {
            $this->error('Tidak ada email tujuan di tabel users.');
            return Command::FAILURE;
        }

        $sent = 0;
        $failed = 0;

        foreach ($logs as $log) {
            if (!$log->pelanggan) {
                $this->warn('Lewati customer_id ' . $log->customer_id . ' karena data pelanggan tidak ditemukan.');
                continue;
            }

            $today = Carbon::today();
            $akhirKontrak = Carbon::parse($log->pelanggan->akhir_kontrak);
            $sisaHari = $today->diffInDays($akhirKontrak, false);

            $customer = (object) [
                'nama_pelanggan'      => $log->pelanggan->nama_pelanggan,
                'no_kontrak'          => $log->pelanggan->no_kontrak,
                'sisa_hari'           => $sisaHari,
                'kategori_reminder'   => $log->kategori_reminder,
            ];

            try {
                foreach ($emails as $email) {
                    $this->line('Mengirim email ke: ' . $email . ' | pelanggan: ' . $customer->nama_pelanggan);

                    Mail::to($email)->send(new ReminderContractMail($customer));
                }

                $log->update([
                    'status'  => 'sudah dikirim',
                    'sent_at' => now(),
                ]);

                $this->info('Berhasil kirim untuk customer_id ' . $log->customer_id);

                $sent++;
            } catch (\Exception $e) {
                $log->update([
                    'status' => 'gagal',
                ]);

                $this->error('Gagal kirim untuk customer_id ' . $log->customer_id . ': ' . $e->getMessage());

                Log::error('SMTP Reminder Error', [
                    'customer_id'   => $log->customer_id,
                    'email_targets' => $emails->toArray(),
                    'message'       => $e->getMessage(),
                ]);

                $failed++;
            }
        }

        $this->info("Email berhasil dikirim: {$sent}, gagal: {$failed}");

        return Command::SUCCESS;
    }
}