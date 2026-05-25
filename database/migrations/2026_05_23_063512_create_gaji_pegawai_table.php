<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gaji_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai')->cascadeOnDelete();
            $table->tinyInteger('periode_bulan');
            $table->smallInteger('periode_tahun');
            $table->decimal('total_penghasilan', 12, 2);
            $table->decimal('total_potongan', 12, 2);
            $table->decimal('gaji_bersih', 12, 2);
            $table->string('status');
            $table->date('tanggal_bayar')->nullable();
            $table->string('metode_bayar')->nullable();
            $table->string('slip_path')->nullable();
            $table->foreignId('dibuat_oleh')->constrained('users');
            $table->timestamps();

            $table->unique(['pegawai_id', 'periode_bulan', 'periode_tahun'], 'gaji_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji_pegawai');
    }
};
