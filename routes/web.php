<?php

use App\Http\Controllers\Admin\AbsensiPegawaiController;
use App\Http\Controllers\Admin\AbsensiSiswaController;
use App\Http\Controllers\Admin\DapodikController;
use App\Http\Controllers\Admin\DetailGajiController;
use App\Http\Controllers\Admin\EkstrakurikulerController;
use App\Http\Controllers\Admin\GajiPegawaiController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\KomponenGajiController;
use App\Http\Controllers\Admin\KurikulumController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\NilaiController;
use App\Http\Controllers\Admin\NotificationsController;
use App\Http\Controllers\Admin\OrangTuaController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PembayaranSppController;
use App\Http\Controllers\Admin\RaporController;
use App\Http\Controllers\Admin\RekapNilaiController;
use App\Http\Controllers\Admin\SekolahController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\SiswaEkskulController;
use App\Http\Controllers\Admin\SiswaKelasController;
use App\Http\Controllers\Admin\TagihanSppController;
use App\Http\Controllers\Admin\TahunPelajaranController;
use App\Http\Controllers\Admin\TarifSppController;
use App\Http\Controllers\Admin\TemplateRaporController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'authenticate']);
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('sekolah', SekolahController::class);
    Route::resource('tahun-pelajaran', TahunPelajaranController::class);
    Route::resource('kurikulum', KurikulumController::class);
    Route::resource('jurusan', JurusanController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('mata-pelajaran', MataPelajaranController::class);
    Route::resource('jadwal-pelajaran', JadwalPelajaranController::class);
    Route::resource('users', UserController::class);

    Route::get('siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    Route::post('siswa/import', [SiswaController::class, 'importStore'])->name('siswa.import.store');
    Route::post('siswa/api', [SiswaController::class, 'api'])->name('siswa.api');
    Route::resource('siswa', SiswaController::class);
    Route::get('orang-tua/link', [OrangTuaController::class, 'link'])->name('orang-tua.link');
    Route::post('orang-tua/link', [OrangTuaController::class, 'linkStore'])->name('orang-tua.link.store');
    Route::resource('orang-tua', OrangTuaController::class);
    Route::resource('pegawai', PegawaiController::class);
    Route::resource('ekstrakurikuler', EkstrakurikulerController::class);
    Route::post('siswa-ekskul/api', [SiswaEkskulController::class, 'api'])->name('siswa-ekskul.api');
    Route::resource('siswa-ekskul', SiswaEkskulController::class);
    Route::post('siswa-kelas/api', [SiswaKelasController::class, 'api'])->name('siswa-kelas.api');
    Route::resource('siswa-kelas', SiswaKelasController::class)->only(['index', 'show', 'destroy']);

    Route::resource('absensi-siswa', AbsensiSiswaController::class);
    Route::resource('absensi-pegawai', AbsensiPegawaiController::class);
    Route::post('nilai/api', [NilaiController::class, 'api'])->name('nilai.api');
    Route::resource('nilai', NilaiController::class);
    Route::post('rekap-nilai/api', [RekapNilaiController::class, 'api'])->name('rekap-nilai.api');
    Route::resource('rekap-nilai', RekapNilaiController::class);

    Route::get('rapor/{rapor}/preview', [RaporController::class, 'preview'])->name('rapor.preview');
    Route::post('rapor/{rapor}/publish', [RaporController::class, 'publish'])->name('rapor.publish');
    Route::resource('rapor', RaporController::class);
    Route::resource('template-rapor', TemplateRaporController::class);

    Route::resource('tarif-spp', TarifSppController::class);
    Route::post('tagihan-spp/api', [TagihanSppController::class, 'api'])->name('tagihan-spp.api');
    Route::resource('tagihan-spp', TagihanSppController::class);
    Route::post('pembayaran-spp/api', [PembayaranSppController::class, 'api'])->name('pembayaran-spp.api');
    Route::resource('pembayaran-spp', PembayaranSppController::class);
    Route::resource('komponen-gaji', KomponenGajiController::class);
    Route::post('komponen-gaji/api', [KomponenGajiController::class, 'api'])->name('komponen-gaji.api');
    Route::post('gaji-pegawai/api', [GajiPegawaiController::class, 'api'])->name('gaji-pegawai.api');
    Route::resource('gaji-pegawai', GajiPegawaiController::class);
    Route::post('detail-gaji/api', [DetailGajiController::class, 'api'])->name('detail-gaji.api');
    Route::resource('detail-gaji', DetailGajiController::class);

    Route::post('absensi-siswa/api', [AbsensiSiswaController::class, 'api'])->name('absensi-siswa.api');
    Route::post('absensi-pegawai/api', [AbsensiPegawaiController::class, 'api'])->name('absensi-pegawai.api');
    Route::post('jadwal-pelajaran/api', [JadwalPelajaranController::class, 'api'])->name('jadwal-pelajaran.api');
    Route::post('kelas/api', [KelasController::class, 'api'])->name('kelas.api');
    Route::post('pegawai/api', [PegawaiController::class, 'api'])->name('pegawai.api');
    Route::post('orang-tua/api', [OrangTuaController::class, 'api'])->name('orang-tua.api');
    Route::post('ekstrakurikuler/api', [EkstrakurikulerController::class, 'api'])->name('ekstrakurikuler.api');
    Route::post('users/api', [UserController::class, 'api'])->name('users.api');
    Route::post('tahun-pelajaran/rollover', [TahunPelajaranController::class, 'rollover'])->name('tahun-pelajaran.rollover');
    Route::post('tahun-pelajaran/api', [TahunPelajaranController::class, 'api'])->name('tahun-pelajaran.api');
    Route::post('kurikulum/api', [KurikulumController::class, 'api'])->name('kurikulum.api');
    Route::post('jurusan/api', [JurusanController::class, 'api'])->name('jurusan.api');
    Route::post('mata-pelajaran/api', [MataPelajaranController::class, 'api'])->name('mata-pelajaran.api');
    Route::post('tarif-spp/api', [TarifSppController::class, 'api'])->name('tarif-spp.api');
    Route::post('template-rapor/api', [TemplateRaporController::class, 'api'])->name('template-rapor.api');
    Route::post('rapor/api', [RaporController::class, 'api'])->name('rapor.api');
    Route::post('sekolah/api', [SekolahController::class, 'api'])->name('sekolah.api');

    Route::post('notifications/read-all', [NotificationsController::class, 'readAll'])->name('notifications.read-all');

    Route::prefix('dapodik')->name('dapodik.')->group(function () {
        Route::get('/', [DapodikController::class, 'index'])->name('index');
        Route::get('settings', [DapodikController::class, 'settings'])->name('settings');
        Route::post('settings', [DapodikController::class, 'settingsUpdate'])->name('settings.update');
        Route::post('sync', [DapodikController::class, 'triggerSync'])->name('sync');
        Route::get('sync-status', [DapodikController::class, 'syncStatus'])->name('sync-status');
        Route::get('log', [DapodikController::class, 'log'])->name('log');
        Route::get('log/{log}', [DapodikController::class, 'logShow'])->name('log.show');
        Route::get('conflict', [DapodikController::class, 'conflict'])->name('conflict');
    });
});

require __DIR__.'/parent.php';
