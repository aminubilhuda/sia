<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kurikulum_id')->constrained('kurikulum')->cascadeOnDelete();
            $table->string('kode', 20);
            $table->string('nama');
            $table->string('kelompok');
            $table->tinyInteger('tingkat');
            $table->string('jurusan', 100)->nullable();
            $table->tinyInteger('jam_per_minggu')->default(2);
            $table->tinyInteger('kkm')->nullable();
            $table->text('capaian_pembelajaran')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_pelajaran');
    }
};
