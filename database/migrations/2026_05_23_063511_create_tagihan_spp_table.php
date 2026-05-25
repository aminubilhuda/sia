<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan_spp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('tahun_pelajaran_id')->constrained('tahun_pelajaran')->cascadeOnDelete();
            $table->tinyInteger('bulan');
            $table->smallInteger('tahun');
            $table->foreignId('tarif_spp_id')->constrained('tarif_spp');
            $table->decimal('nominal_tagihan', 12, 2);
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('denda', 12, 2)->default(0);
            $table->decimal('nominal_akhir', 12, 2);
            $table->string('status');
            $table->date('tanggal_jatuh_tempo');
            $table->timestamps();

            $table->unique(['siswa_id', 'tahun_pelajaran_id', 'bulan', 'tahun'], 'tagihan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan_spp');
    }
};
