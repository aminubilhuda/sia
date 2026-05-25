<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_gaji', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gaji_pegawai_id')->constrained('gaji_pegawai')->cascadeOnDelete();
            $table->foreignId('komponen_gaji_id')->constrained('komponen_gaji');
            $table->decimal('nominal', 12, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_gaji');
    }
};
