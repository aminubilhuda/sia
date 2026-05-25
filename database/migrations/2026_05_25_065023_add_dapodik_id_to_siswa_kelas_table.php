<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa_kelas', function (Blueprint $table) {
            $table->string('dapodik_id', 50)->nullable()->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('siswa_kelas', function (Blueprint $table) {
            $table->dropColumn('dapodik_id');
        });
    }
};
