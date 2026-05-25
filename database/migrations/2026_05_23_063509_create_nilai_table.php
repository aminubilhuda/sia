<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('tahun_pelajaran_id')->constrained('tahun_pelajaran')->cascadeOnDelete();
            $table->string('semester');
            $table->string('komponen', 50);
            $table->decimal('nilai', 5, 2);
            $table->decimal('bobot', 5, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('input_oleh')->constrained('users');
            $table->timestamps();

            $table->unique(['siswa_id', 'mata_pelajaran_id', 'tahun_pelajaran_id', 'semester', 'komponen'], 'nilai_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
