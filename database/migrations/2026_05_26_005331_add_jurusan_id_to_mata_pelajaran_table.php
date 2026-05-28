<?php

use App\Models\Jurusan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->foreignId('jurusan_id')->nullable()->constrained('jurusans')->nullOnDelete()->after('tingkat');
        });

        DB::table('mata_pelajaran')->orderBy('id')->chunk(100, function ($rows) {
            foreach ($rows as $row) {
                if (empty($row->jurusan)) {
                    continue;
                }

                $jurusan = Jurusan::firstOrCreate(
                    ['nama' => $row->jurusan],
                    ['kode' => strtoupper(substr($row->jurusan, 0, 20)), 'is_active' => true]
                );

                DB::table('mata_pelajaran')->where('id', $row->id)->update(['jurusan_id' => $jurusan->id]);
            }
        });

        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->dropColumn('jurusan');
        });
    }

    public function down(): void
    {
        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->string('jurusan', 100)->nullable()->after('tingkat');
        });

        DB::table('mata_pelajaran')->orderBy('id')->chunk(100, function ($rows) {
            foreach ($rows as $row) {
                if (empty($row->jurusan_id)) {
                    continue;
                }

                $jurusan = Jurusan::find($row->jurusan_id);
                if ($jurusan) {
                    DB::table('mata_pelajaran')->where('id', $row->id)->update(['jurusan' => $jurusan->nama]);
                }
            }
        });

        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->dropColumn('jurusan_id');
        });
    }
};
