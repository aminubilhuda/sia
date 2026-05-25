<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurikulum', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('kode', 20);
            $table->text('deskripsi')->nullable();
            $table->string('tipe_penilaian');
            $table->string('tipe_rapor');
            $table->json('komponen_nilai');
            $table->json('bobot_nilai');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kurikulum');
    }
};
