<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rapor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('tahun_pelajaran_id')->constrained('tahun_pelajaran')->cascadeOnDelete();
            $table->string('semester');
            $table->foreignId('template_rapor_id')->constrained('template_rapor');
            $table->smallInteger('total_kehadiran_hadir')->default(0);
            $table->smallInteger('total_kehadiran_sakit')->default(0);
            $table->smallInteger('total_kehadiran_izin')->default(0);
            $table->smallInteger('total_kehadiran_alpa')->default(0);
            $table->smallInteger('total_hari_efektif')->default(0);
            $table->text('catatan_wali_kelas')->nullable();
            $table->text('prestasi')->nullable();
            $table->json('ekstra_kurikuler')->nullable();
            $table->string('status');
            $table->foreignId('diterbitkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diterbitkan_at')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();

            $table->unique(['siswa_id', 'tahun_pelajaran_id', 'semester'], 'rapor_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapor');
    }
};
