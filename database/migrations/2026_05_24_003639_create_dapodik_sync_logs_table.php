<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dapodik_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('entity', 50);
            $table->string('status', 20);
            $table->integer('total')->default(0);
            $table->integer('inserted')->default(0);
            $table->integer('updated')->default(0);
            $table->integer('failed')->default(0);
            $table->json('errors')->nullable();
            $table->text('message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dapodik_sync_logs');
    }
};
