<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('tahun_pelajaran_id')->constrained('tahun_pelajaran')->cascadeOnDelete();
            $table->string('semester');
            $table->decimal('nilai_pengetahuan', 5, 2)->nullable();
            $table->decimal('nilai_keterampilan', 5, 2)->nullable();
            $table->string('nilai_sikap_spiritual')->nullable();
            $table->string('nilai_sikap_sosial')->nullable();
            $table->decimal('nilai_akhir', 5, 2);
            $table->string('predikat', 20)->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('tuntas')->default(false);
            $table->timestamps();

            $table->unique(['siswa_id', 'mata_pelajaran_id', 'tahun_pelajaran_id', 'semester'], 'rekap_nilai_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_nilai');
    }
};
