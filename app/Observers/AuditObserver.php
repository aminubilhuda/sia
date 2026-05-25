<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->log($model, 'create', null, $model->toArray());
    }

    public function updated(Model $model): void
    {
        $changed = $model->getDirty();
        $original = array_intersect_key($model->getOriginal(), $changed);

        if (empty($changed)) {
            return;
        }

        $this->log($model, 'update', $original, $changed);
    }

    public function deleted(Model $model): void
    {
        $this->log($model, 'delete', $model->toArray(), null);
    }

    public function restored(Model $model): void
    {
        $this->log($model, 'restore', null, $model->toArray());
    }

    protected function log(Model $model, string $aksi, ?array $dataLama, ?array $dataBaru): void
    {
        $tipe = $this->resolveTipe(get_class($model));

        if (! $tipe) {
            return;
        }

        $sensitiveModels = [
            'nilai', 'spp', 'gaji', 'siswa', 'pegawai', 'absensi', 'pengguna', 'sistem',
        ];

        if (! in_array($tipe, $sensitiveModels)) {
            return;
        }

        $cleanData = fn (?array $data): ?array => $data
            ? collect($data)->except(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])->toArray()
            : null;

        AuditLog::create([
            'user_id' => Auth::id(),
            'tipe' => $tipe,
            'aksi' => $aksi,
            'tabel' => $model->getTable(),
            'target_id' => $model->getKey(),
            'data_lama' => $cleanData($dataLama),
            'data_baru' => $cleanData($dataBaru),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    protected function resolveTipe(string $class): ?string
    {
        $map = [
            'App\Models\Nilai' => 'nilai',
            'App\Models\RekapNilai' => 'nilai',
            'App\Models\Rapor' => 'nilai',
            'App\Models\PembayaranSpp' => 'spp',
            'App\Models\KoreksiPembayaran' => 'spp',
            'App\Models\TagihanSpp' => 'spp',
            'App\Models\GajiPegawai' => 'gaji',
            'App\Models\DetailGaji' => 'gaji',
            'App\Models\Siswa' => 'siswa',
            'App\Models\Pegawai' => 'pegawai',
            'App\Models\AbsensiSiswa' => 'absensi',
            'App\Models\AbsensiPegawai' => 'absensi',
            'App\Models\User' => 'pengguna',
            'App\Models\Settings' => 'sistem',
            'App\Models\Sekolah' => 'sistem',
        ];

        return $map[$class] ?? null;
    }
}
