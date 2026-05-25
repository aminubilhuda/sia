<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class DapodikSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'dapodik_base_url', 'value' => 'https://api.dapodik.kemdikbud.go.id', 'grup' => 'dapodik', 'keterangan' => 'Base URL API Dapodik Kemdikbudristek'],
            ['key' => 'dapodik_api_key', 'value' => '', 'grup' => 'dapodik', 'keterangan' => 'API Key/token untuk akses Dapodik'],
            ['key' => 'dapodik_npsn', 'value' => '', 'grup' => 'dapodik', 'keterangan' => 'NPSN sekolah untuk sinkronisasi'],
            ['key' => 'dapodik_timeout', 'value' => '30', 'grup' => 'dapodik', 'keterangan' => 'Timeout (detik) untuk request ke API Dapodik'],
            ['key' => 'dapodik_retry', 'value' => '3', 'grup' => 'dapodik', 'keterangan' => 'Jumlah retry otomatis jika request gagal'],
            ['key' => 'dapodik_entities', 'value' => json_encode(['sekolah', 'peserta_didik', 'pengguna', 'kelas', 'mata_pelajaran', 'anggota_kelas']), 'grup' => 'dapodik', 'keterangan' => 'Daftar entity yang di-sync (JSON array)'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting,
            );
        }
    }
}
