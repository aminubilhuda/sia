<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nisn', 10)->unique()->nullable();
            $table->string('nis', 20)->unique();
            $table->string('nama_lengkap');
            $table->string('nama_panggilan', 100)->nullable();
            $table->string('jenis_kelamin');
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('agama');
            $table->text('alamat');
            $table->string('rt_rw', 10)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('foto')->nullable();
            $table->tinyInteger('anak_ke')->nullable();
            $table->tinyInteger('jumlah_saudara')->nullable();
            $table->decimal('tinggi_badan', 5, 1)->nullable();
            $table->decimal('berat_badan', 5, 1)->nullable();
            $table->string('golongan_darah')->nullable();
            $table->string('kebutuhan_khusus')->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->date('tanggal_masuk');
            $table->string('status');
            $table->string('dapodik_id', 50)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
