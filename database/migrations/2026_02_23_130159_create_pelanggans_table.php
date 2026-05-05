<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();

            // identitas kontrak
            $table->string('no_kontrak', 50)->nullable();
            $table->string('nama_pejabat_telkom')->nullable();
            $table->string('nama_pelanggan')->nullable();
            $table->string('nama_pic')->nullable();
            $table->string('alamat')->nullable();
            $table->string('no_hp_pic', 20)->nullable();

            // kontrak
            $table->string('layanan_pelanggan')->nullable();
            $table->date('awal_kontrak')->nullable();
            $table->date('akhir_kontrak')->nullable();
            $table->string('jangka_waktu')->nullable();
            $table->date('tanggal_ttd')->nullable();

            $table->decimal('pendapatan', 15, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};