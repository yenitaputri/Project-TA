<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_kontraks', function (Blueprint $table) {
            $table->id();

            // relasi ke pelanggan (boleh null dulu karena sesuai flow: upload->OCR->review->baru simpan pelanggan)
            $table->foreignId('pelanggan_id')->nullable()->constrained('pelanggans')->nullOnDelete();

            // file metadata
            $table->string('nama_file');
            $table->string('path_file');
            $table->unsignedBigInteger('ukuran_file'); // bytes
            $table->string('mime', 50);

            // OCR pipeline (sesuai flowchart)
            $table->string('status')->default('uploaded'); // uploaded|processing|extracted|confirmed|failed
            $table->longText('raw_text')->nullable();      // hasil OCR tesseract
            $table->json('hasil_ekstraksi')->nullable();   // hasil regex di Laravel
            $table->text('error_message')->nullable();   // kalau OCR gagal

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_kontraks');
    }
};