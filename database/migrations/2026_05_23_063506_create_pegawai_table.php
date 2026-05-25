<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 30)->unique()->nullable();
            $table->string('nuptk', 16)->unique()->nullable();
            $table->string('nik', 16)->unique()->nullable();
            $table->string('nama_lengkap');
            $table->string('jenis_kelamin');
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('agama');
            $table->text('alamat');
            $table->string('telepon', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('foto')->nullable();
            $table->string('jenis_pegawai');
            $table->string('status_kepegawaian');
            $table->string('golongan', 10)->nullable();
            $table->string('jabatan', 100)->nullable();
            $table->string('pendidikan_terakhir');
            $table->string('jurusan_pendidikan', 100)->nullable();
            $table->date('tanggal_bergabung');
            $table->string('status');
            $table->string('nomor_rekening', 50)->nullable();
            $table->string('nama_bank', 100)->nullable();
            $table->string('npwp', 20)->nullable();
            $table->string('dapodik_id', 50)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
