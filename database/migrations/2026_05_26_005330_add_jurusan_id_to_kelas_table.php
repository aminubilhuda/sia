<?php

use App\Models\Jurusan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->foreignId('jurusan_id')->nullable()->constrained('jurusans')->nullOnDelete()->after('tingkat');
        });

        DB::table('kelas')->orderBy('id')->chunk(100, function ($rows) {
            foreach ($rows as $row) {
                if (empty($row->jurusan)) {
                    continue;
                }

                $jurusanName = trim(explode(' ', $row->jurusan)[0]);
                if (empty($jurusanName)) {
                    continue;
                }

                $jurusan = Jurusan::firstOrCreate(
                    ['nama' => $jurusanName],
                    ['kode' => strtoupper(substr($jurusanName, 0, 20)), 'is_active' => true]
                );

                DB::table('kelas')->where('id', $row->id)->update(['jurusan_id' => $jurusan->id]);
            }
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn('jurusan');
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->string('jurusan', 100)->nullable()->after('tingkat');
        });

        DB::table('kelas')->orderBy('id')->chunk(100, function ($rows) {
            foreach ($rows as $row) {
                if (empty($row->jurusan_id)) {
                    continue;
                }

                $jurusan = Jurusan::find($row->jurusan_id);
                if ($jurusan) {
                    DB::table('kelas')->where('id', $row->id)->update(['jurusan' => $jurusan->nama]);
                }
            }
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn('jurusan_id');
        });
    }
};
