<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenKontrak extends Model
{

    protected $fillable = [

        'pelanggan_id',

        'nama_file',
        'path_file',
        'ukuran_file',
        'mime',

        'status',

        'raw_text',
        'hasil_ekstraksi',

        'error_message'

    ];
    protected $casts = [
        'hasil_ekstraksi' => 'array',
    ];
}