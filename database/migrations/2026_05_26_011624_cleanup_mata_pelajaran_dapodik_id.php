<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->dropUnique(['dapodik_id']);
            $table->tinyInteger('tingkat')->nullable()->change();
        });

        $referencedTables = ['absensi_siswa', 'jadwal_pelajaran', 'mengajar', 'nilai', 'rekap_nilai'];

        $duplicates = DB::table('mata_pelajaran')
            ->select('kode', DB::raw('MIN(id) as keep_id'))
            ->groupBy('kode')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {
            $idsToDelete = DB::table('mata_pelajaran')
                ->where('kode', $dup->kode)
                ->where('id', '!=', $dup->keep_id)
                ->pluck('id');

            foreach ($referencedTables as $table) {
                DB::table($table)
                    ->whereIn('mata_pelajaran_id', $idsToDelete)
                    ->update(['mata_pelajaran_id' => $dup->keep_id]);
            }

            DB::table('mata_pelajaran')
                ->whereIn('id', $idsToDelete)
                ->delete();
        }

        DB::statement('UPDATE mata_pelajaran SET dapodik_id = kode, tingkat = NULL, jurusan_id = NULL');

        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->unique('dapodik_id');
        });
    }

    public function down(): void
    {
        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->dropUnique(['dapodik_id']);
            $table->tinyInteger('tingkat')->nullable(false)->change();
        });
    }
};
