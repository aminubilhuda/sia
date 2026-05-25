<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koreksi_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembayaran_spp_id')->constrained('pembayaran_spp')->cascadeOnDelete();
            $table->decimal('nominal_sebelum', 12, 2);
            $table->decimal('nominal_sesudah', 12, 2);
            $table->text('alasan');
            $table->foreignId('dibuat_oleh')->constrained('users');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koreksi_pembayaran');
    }
};
