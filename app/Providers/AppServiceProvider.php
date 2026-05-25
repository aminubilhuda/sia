<?php

namespace App\Providers;

use App\Models\AbsensiPegawai;
use App\Models\AbsensiSiswa;
use App\Models\GajiPegawai;
use App\Models\Nilai;
use App\Models\Pegawai;
use App\Models\PembayaranSpp;
use App\Models\RekapNilai;
use App\Models\Siswa;
use App\Models\User;
use App\Observers\AuditObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Nilai::observe(AuditObserver::class);
        RekapNilai::observe(AuditObserver::class);
        PembayaranSpp::observe(AuditObserver::class);
        GajiPegawai::observe(AuditObserver::class);
        Siswa::observe(AuditObserver::class);
        Pegawai::observe(AuditObserver::class);
        AbsensiSiswa::observe(AuditObserver::class);
        AbsensiPegawai::observe(AuditObserver::class);
        User::observe(AuditObserver::class);
    }
}
