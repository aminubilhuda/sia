<?php

namespace App\Jobs;

use App\Services\DapodikService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

class SyncJadwalJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(DapodikService $dapodik): void
    {
        $result = $dapodik->syncJadwal();
        $dapodik->logResult($result);
        SyncAllJob::notifyAdmins($result);
    }
}
