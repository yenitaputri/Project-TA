<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->string('kategori_reminder'); // 3 bulan, 2 bulan, 1 bulan, expired
            $table->timestamp('sent_at')->nullable();
            $table->string('status')->default('belum dikirim'); 
            $table->timestamps();

            // PERBAIKAN DI SINI
            $table->foreign('customer_id')
                ->references('id')
                ->on('pelanggans')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminder_logs');
    }
};