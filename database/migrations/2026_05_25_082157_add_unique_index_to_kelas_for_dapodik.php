<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Clean up duplicate kelas records first
        $duplicates = DB::table('kelas')
            ->select('nama_kelas', 'tingkat', 'tahun_pelajaran_id')
            ->groupBy('nama_kelas', 'tingkat', 'tahun_pelajaran_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {
            $keepId = DB::table('kelas')
                ->where('nama_kelas', $dup->nama_kelas)
                ->where('tingkat', $dup->tingkat)
                ->where('tahun_pelajaran_id', $dup->tahun_pelajaran_id)
                ->orderBy('id')
                ->value('id');

            $dupeIds = DB::table('kelas')
                ->where('nama_kelas', $dup->nama_kelas)
                ->where('tingkat', $dup->tingkat)
                ->where('tahun_pelajaran_id', $dup->tahun_pelajaran_id)
                ->where('id', '!=', $keepId)
                ->pluck('id');

            // Remove siswa_kelas entries pointing to duplicate kelas
            DB::table('siswa_kelas')
                ->whereIn('kelas_id', $dupeIds)
                ->delete();

            // Remove duplicate kelas
            DB::table('kelas')
                ->whereIn('id', $dupeIds)
                ->delete();
        }

        // Add unique index
        Schema::table('kelas', function (Blueprint $table) {
            $table->unique(['nama_kelas', 'tingkat', 'tahun_pelajaran_id'], 'kelas_unique_name_tingkat_tp');
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropUnique('kelas_unique_name_tingkat_tp');
        });
    }
};
