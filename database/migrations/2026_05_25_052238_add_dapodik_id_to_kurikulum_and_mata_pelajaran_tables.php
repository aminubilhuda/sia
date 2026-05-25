<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kurikulum', function (Blueprint $table) {
            $table->string('dapodik_id', 50)->nullable()->unique()->after('id');
        });

        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->string('dapodik_id', 50)->nullable()->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('mata_pelajaran', function (Blueprint $table) {
            $table->dropUnique(['dapodik_id']);
            $table->dropColumn('dapodik_id');
        });

        Schema::table('kurikulum', function (Blueprint $table) {
            $table->dropUnique(['dapodik_id']);
            $table->dropColumn('dapodik_id');
        });
    }
};
