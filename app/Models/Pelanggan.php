<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{

protected $fillable = [
'no_kontrak',
'nama_pejabat_telkom',
'nama_pelanggan',
'nama_pic',
'alamat',
'no_hp_pic',
'layanan_pelanggan',
'awal_kontrak',
'akhir_kontrak',
'jangka_waktu',
'tanggal_ttd',
'pendapatan'
];
protected $casts = [
    'awal_kontrak' => 'date',
    'akhir_kontrak' => 'date',
    'tanggal_ttd' => 'date',
];

public function reminderLogs()
{
    return $this->hasMany(ReminderLog::class, 'customer_id');
}

}