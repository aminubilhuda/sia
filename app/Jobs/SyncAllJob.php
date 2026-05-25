<?php

namespace App\Jobs;

use App\DataTransferObjects\SyncResult;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\DapodikSyncComplete;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

class SyncAllJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(): void
    {
        $entities = json_decode(Setting::getValue('dapodik_entities', '["sekolah","peserta_didik","pengguna","kelas","mata_pelajaran","anggota_kelas"]'), true) ?? [];

        if (in_array('sekolah', $entities)) {
            SyncSekolahJob::dispatch();
        }

        if (in_array('peserta_didik', $entities)) {
            SyncPesertaDidikJob::dispatch();
        }

        if (in_array('pengguna', $entities)) {
            SyncPenggunaJob::dispatch();
        }

        if (in_array('kelas', $entities)) {
            SyncKelasJob::dispatch();
        }

        if (in_array('jadwal', $entities)) {
            SyncJadwalJob::dispatch();
        }

        if (in_array('mata_pelajaran', $entities)) {
            SyncMataPelajaranJob::dispatch();
        }

        if (in_array('ekstrakurikuler', $entities)) {
            SyncEkstrakurikulerJob::dispatch();
        }

        if (in_array('anggota_kelas', $entities)) {
            SyncAnggotaKelasJob::dispatch();
        }
    }

    public static function notifyAdmins(SyncResult $result): void
    {
        $admins = User::permission('dapodik.view')->get();

        foreach ($admins as $admin) {
            $admin->notify(new DapodikSyncComplete($result));
        }
    }
}
