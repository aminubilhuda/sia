<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_pelajaran_id')->constrained('tahun_pelajaran')->cascadeOnDelete();
            $table->foreignId('kurikulum_id')->constrained('kurikulum')->cascadeOnDelete();
            $table->string('nama_kelas', 20);
            $table->tinyInteger('tingkat');
            $table->string('jurusan', 100)->nullable();
            $table->foreignId('wali_kelas_id')->nullable()->constrained('pegawai')->nullOnDelete();
            $table->tinyInteger('kapasitas')->default(32);
            $table->string('ruangan', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
