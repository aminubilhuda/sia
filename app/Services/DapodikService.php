<?php

namespace App\Services;

use App\DataTransferObjects\SyncResult;
use App\Models\DapodikSyncLog;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\MataPelajaran;
use App\Models\OrangTua;
use App\Models\Pegawai;
use App\Models\Sekolah;
use App\Models\Setting;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TahunPelajaran;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DapodikService
{
    protected string $baseUrl;

    protected string $apiKey;

    protected string $npsn;

    protected int $timeout;

    protected int $retry;

    protected int $rateLimitPerMinute;

    public function __construct()
    {
        $this->baseUrl = Setting::getValue('dapodik_base_url', config('dapodik.base_url'));
        $this->apiKey = Setting::getValue('dapodik_api_key', config('dapodik.api_key'));
        $this->npsn = Setting::getValue('dapodik_npsn', config('dapodik.npsn'));
        $this->timeout = (int) Setting::getValue('dapodik_timeout', config('dapodik.timeout'));
        $this->retry = (int) Setting::getValue('dapodik_retry', config('dapodik.retry'));
        $this->rateLimitPerMinute = (int) config('dapodik.rate_limit_per_minute', 30);
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey) && ! empty($this->npsn);
    }

    public function syncSekolah(): SyncResult
    {
        $startedAt = now();

        $response = $this->get('/getSekolah', ['npsn' => $this->npsn]);

        if ($response === null) {
            return SyncResult::error('sekolah', 'Tidak dapat terhubung ke server Dapodik.');
        }

        if ($response->failed()) {
            return SyncResult::error('sekolah', 'Gagal fetch data sekolah: '.$response->status());
        }

        $data = $response->json();
        $rows = $data['rows'] ?? [];

        if (isset($rows['npsn']) || isset($rows['sekolah_id'])) {
            $rows = [$rows];
        }

        if (empty($rows)) {
            $rows = [$data];
        }

        $inserted = 0;
        $updated = 0;
        $errors = [];

        foreach ($rows as $item) {
            try {
                $mapped = $this->trimData([
                    'npsn' => $item['npsn'] ?? $this->npsn,
                    'nama_sekolah' => $item['nama'] ?? '',
                    'jenjang' => $item['bentuk_pendidikan_id_str'] ?? '',
                    'alamat' => $item['alamat_jalan'] ?? '',
                    'kota' => $item['kabupaten_kota'] ?? ($item['kota'] ?? ''),
                    'provinsi' => $item['provinsi'] ?? '',
                    'kode_pos' => $item['kode_pos'] ?? '',
                    'telepon' => $item['nomor_telepon'] ?? ($item['telepon'] ?? ''),
                    'email' => $item['email'] ?? '',
                    'website' => $item['website'] ?? '',
                    'dapodik_last_sync' => now(),
                ]);

                $existing = Sekolah::where('npsn', $mapped['npsn'])->first();
                if ($existing) {
                    $existing->update($mapped);
                    $updated++;
                } else {
                    Sekolah::create($mapped);
                    $inserted++;
                }
            } catch (\Exception $e) {
                $errors[] = ['error' => $e->getMessage()];
            }
        }

        $failed = count($errors);

        if ($failed > 0 && $inserted + $updated === 0) {
            return SyncResult::error('sekolah', 'Gagal sync sekolah.', $errors);
        }

        return new SyncResult(
            entity: 'sekolah',
            status: $failed > 0 ? 'partial' : 'success',
            total: count($rows),
            inserted: $inserted,
            updated: $updated,
            failed: $failed,
            errors: $errors,
            message: sprintf('Sekolah: %d baru, %d diperbarui.', $inserted, $updated),
            startedAt: $startedAt->toDateTimeString(),
            finishedAt: now()->toDateTimeString(),
        );
    }

    protected function getOrCreateTahunPelajaranFromRombel(array $items): ?TahunPelajaran
    {
        $existing = TahunPelajaran::where('is_aktif', true)->first();
        if ($existing) {
            return $existing;
        }

        foreach ($items as $item) {
            $semesterId = $item['semester_id'] ?? null;
            if (empty($semesterId)) {
                continue;
            }

            $year = (int) substr((string) $semesterId, 0, 4);
            if ($year < 2000 || $year > 2100) {
                continue;
            }

            $nama = $year.'/'.($year + 1);

            $tp = TahunPelajaran::where('nama', $nama)->first();
            if ($tp) {
                $tp->update(['is_aktif' => true]);

                return $tp;
            }

            $semester = ((int) substr((string) $semesterId, -1)) === 1 ? '1' : '2';
            $tanggalMulai = $year.'-07-01';
            $tanggalSelesai = ($year + 1).'-06-30';

            return TahunPelajaran::create([
                'nama' => $nama,
                'semester_aktif' => $semester,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'is_aktif' => true,
            ]);
        }

        return null;
    }

    public function syncKelas(): SyncResult
    {
        $startedAt = now();

        $response = $this->get('/getRombonganBelajar', ['npsn' => $this->npsn]);

        if ($response === null) {
            return SyncResult::error('kelas', 'Tidak dapat terhubung ke server Dapodik.');
        }

        if ($response->failed()) {
            return SyncResult::error('kelas', 'Gagal fetch rombel: '.$response->status());
        }

        $data = $response->json();
        $items = $data['rows'] ?? [];

        if (isset($items['rombongan_belajar_id'])) {
            $items = [$items];
        }

        if (empty($items)) {
            return SyncResult::success('kelas', message: 'Tidak ada data rombel.');
        }

        $tahunPelajaran = $this->getOrCreateTahunPelajaranFromRombel($items);
        if (! $tahunPelajaran) {
            return SyncResult::error('kelas', 'Tidak dapat menentukan tahun pelajaran dari data Dapodik.');
        }

        $this->syncKurikulumFromRombel($items);

        $inserted = 0;
        $updated = 0;
        $errors = [];
        $sekolah = Sekolah::first();

        foreach ($items as $item) {
            try {
                $rombelId = $item['rombongan_belajar_id'] ?? null;
                $nama = $item['nama'] ?? '';
                $tingkat = (int) ($item['tingkat_pendidikan_id'] ?? 10);

                if (empty($rombelId)) {
                    $errors[] = ['error' => 'rombongan_belajar_id kosong, skip'];

                    continue;
                }

                $kurikulumId = null;
                if (! empty($item['kurikulum_id'])) {
                    $kurikulum = Kurikulum::where('dapodik_id', (string) $item['kurikulum_id'])->first();
                    if ($kurikulum) {
                        $kurikulumId = $kurikulum->id;
                    }
                }

                $waliKelasId = null;
                if (! empty($item['ptk_id'])) {
                    $pegawai = Pegawai::where('dapodik_id', $item['ptk_id'])->first();
                    if ($pegawai) {
                        $waliKelasId = $pegawai->id;
                    }
                }

                $kelas = Kelas::where('dapodik_id', $rombelId)->first();

                // Dapodik can return multiple rombel types (intra, projek) for same class with different UUIDs
                if (! $kelas) {
                    $kelas = Kelas::where('tahun_pelajaran_id', $tahunPelajaran->id)
                        ->where('nama_kelas', $nama)
                        ->where('tingkat', $tingkat)
                        ->first();
                }

                $kapasitas = (int) ($item['kapasitas_rombel'] ?? ($item['jumlah_anggota'] ?? ($sekolah?->kapasitas_kelas_default ?? 32)));

                $jurusanNama = $item['jurusan_id_str'] ?? $item['kompetensi_keahlian'] ?? null;
                $jurusanId = null;
                if (! empty($jurusanNama)) {
                    $jurusanRecord = Jurusan::firstOrCreate(
                        ['nama' => $jurusanNama],
                        [
                            'kode' => strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $jurusanNama), 0, 20)),
                            'dapodik_id' => $item['jurusan_id'] ?? null,
                            'is_active' => true,
                        ]
                    );
                    $jurusanId = $jurusanRecord->id;
                }

                $kelasData = $this->trimData(array_filter([
                    'dapodik_id' => $rombelId,
                    'tahun_pelajaran_id' => $tahunPelajaran->id,
                    'kurikulum_id' => $kurikulumId,
                    'nama_kelas' => $nama,
                    'tingkat' => $tingkat,
                    'jurusan_id' => $jurusanId,
                    'wali_kelas_id' => $waliKelasId,
                    'kapasitas' => max($kapasitas, 1),
                ], fn ($v) => ! is_null($v)));

                if ($kelas) {
                    $kelas->update($kelasData);
                    $updated++;
                } else {
                    Kelas::create($kelasData);
                    $inserted++;
                }
            } catch (\Exception $e) {
                $errors[] = ['id' => $item['rombongan_belajar_id'] ?? null, 'error' => $e->getMessage()];
            }
        }

        $failed = count($errors);
        $total = count($items);

        $message = sprintf('Kelas: %d baru, %d diperbarui.', $inserted, $updated);

        if ($failed > 0 && $inserted + $updated === 0) {
            return SyncResult::error('kelas', 'Gagal sync rombel.', $errors);
        }

        $status = $failed > 0 ? 'partial' : 'success';

        return new SyncResult(
            entity: 'kelas',
            status: $status,
            total: $total,
            inserted: $inserted,
            updated: $updated,
            failed: $failed,
            errors: $errors,
            message: $message,
            startedAt: $startedAt->toDateTimeString(),
            finishedAt: now()->toDateTimeString(),
        );
    }

    protected function syncKurikulumFromRombel(array $items): void
    {
        $seen = [];

        foreach ($items as $item) {
            $kurikulumId = $item['kurikulum_id'] ?? null;
            if (empty($kurikulumId) || isset($seen[$kurikulumId])) {
                continue;
            }

            $seen[$kurikulumId] = true;

            $kurikulum = Kurikulum::where('dapodik_id', (string) $kurikulumId)->first();

            $kurikulumData = $this->trimData([
                'dapodik_id' => (string) $kurikulumId,
                'nama' => $item['kurikulum_id_str'] ?? 'Kurikulum '.$kurikulumId,
                'kode' => 'KR-'.$kurikulumId,
                'deskripsi' => $item['kurikulum_id_str'] ?? '',
                'tipe_penilaian' => 'penilaian_rapor',
                'tipe_rapor' => 'kurikulum_merdeka',
                'komponen_nilai' => ['pengetahuan' => 30, 'keterampilan' => 30, 'sikap' => 20, 'projek' => 20],
                'bobot_nilai' => ['uh' => 1, 'uts' => 1, 'uas' => 1],
                'is_active' => true,
            ]);

            if ($kurikulum) {
                $kurikulum->update(array_filter($kurikulumData, fn ($v) => ! is_null($v)));
            } else {
                Kurikulum::create($kurikulumData);
            }
        }
    }

    public function syncJadwal(): SyncResult
    {
        return SyncResult::success('jadwal', message: 'Endpoint jadwal tidak tersedia di API Dapodik. Data jadwal dikelola internal sekolah.');
    }

    public function syncMataPelajaran(): SyncResult
    {
        $startedAt = now();

        $response = $this->get('/getRombonganBelajar', ['npsn' => $this->npsn]);

        if ($response === null) {
            return SyncResult::error('mata_pelajaran', 'Tidak dapat terhubung ke server Dapodik.');
        }

        if ($response->failed()) {
            return SyncResult::error('mata_pelajaran', 'Gagal fetch rombel untuk mata pelajaran: '.$response->status());
        }

        $data = $response->json();
        $rombels = $data['rows'] ?? [];

        if (isset($rombels['rombongan_belajar_id'])) {
            $rombels = [$rombels];
        }

        if (empty($rombels)) {
            return SyncResult::success('mata_pelajaran', message: 'Tidak ada data rombel untuk diekstrak mata pelajarannya.');
        }

        $inserted = 0;
        $updated = 0;
        $errors = [];
        $seen = [];

        foreach ($rombels as $rombel) {
            $pembelajaranList = $rombel['pembelajaran'] ?? [];

            foreach ($pembelajaranList as $pembelajaran) {
                try {
                    $mapelId = $pembelajaran['mata_pelajaran_id'] ?? null;
                    $namaMapel = $pembelajaran['nama_mata_pelajaran'] ?? '';
                    $jam = (int) ($pembelajaran['jam_mengajar_per_minggu'] ?? 2);
                    $kelompok = $pembelajaran['status_di_kurikulum_str'] ?? '';

                    if (empty($mapelId)) {
                        continue;
                    }

                    $kode = (string) $mapelId;

                    if (isset($seen[$kode])) {
                        continue;
                    }
                    $seen[$kode] = true;

                    $mapel = MataPelajaran::where('kode', $kode)->first();

                    $mapelData = $this->trimData(array_filter([
                        'dapodik_id' => $kode,
                        'kode' => $kode,
                        'nama' => $namaMapel,
                        'kelompok' => $kelompok,
                        'jam_per_minggu' => $jam,
                        'is_active' => true,
                    ], fn ($v) => ! is_null($v)));

                    if ($mapel) {
                        $mapel->update($mapelData);
                        $updated++;
                    } else {
                        MataPelajaran::create($mapelData);
                        $inserted++;
                    }
                } catch (\Exception $e) {
                    $errors[] = ['mata_pelajaran_id' => $pembelajaran['mata_pelajaran_id'] ?? null, 'error' => $e->getMessage()];
                }
            }
        }

        $total = count($seen);
        $failed = count($errors);

        $message = sprintf('Mata Pelajaran: %d baru, %d diperbarui.', $inserted, $updated);

        if ($failed > 0 && $inserted + $updated === 0) {
            return SyncResult::error('mata_pelajaran', 'Gagal sync mata pelajaran.', $errors);
        }

        $status = $failed > 0 ? 'partial' : 'success';

        return new SyncResult(
            entity: 'mata_pelajaran',
            status: $status,
            total: $total,
            inserted: $inserted,
            updated: $updated,
            failed: $failed,
            errors: $errors,
            message: $message,
            startedAt: $startedAt->toDateTimeString(),
            finishedAt: now()->toDateTimeString(),
        );
    }

    public function syncAnggotaKelas(): SyncResult
    {
        $startedAt = now();

        $response = $this->get('/getRombonganBelajar', ['npsn' => $this->npsn]);

        if ($response === null) {
            return SyncResult::error('anggota_kelas', 'Tidak dapat terhubung ke server Dapodik.');
        }

        if ($response->failed()) {
            return SyncResult::error('anggota_kelas', 'Gagal fetch rombel: '.$response->status());
        }

        $data = $response->json();
        $items = $data['rows'] ?? [];

        if (isset($items['rombongan_belajar_id'])) {
            $items = [$items];
        }

        if (empty($items)) {
            return SyncResult::success('anggota_kelas', message: 'Tidak ada data rombel.');
        }

        $tahunPelajaran = $this->getOrCreateTahunPelajaranFromRombel($items);
        if (! $tahunPelajaran) {
            return SyncResult::error('anggota_kelas', 'Tidak dapat menentukan tahun pelajaran dari data Dapodik.');
        }

        $inserted = 0;
        $updated = 0;
        $errors = [];

        foreach ($items as $item) {
            $rombelId = $item['rombongan_belajar_id'] ?? null;
            if (empty($rombelId)) {
                continue;
            }

            $kelas = Kelas::where('dapodik_id', $rombelId)->first();

            if (! $kelas) {
                $kelas = Kelas::where('tahun_pelajaran_id', $tahunPelajaran?->id)
                    ->where('nama_kelas', $item['nama'] ?? '')
                    ->where('tingkat', (int) ($item['tingkat_pendidikan_id'] ?? 10))
                    ->first();
            }

            if (! $kelas) {
                $errors[] = ['rombongan_belajar_id' => $rombelId, 'error' => 'Kelas belum di-sync, skip anggota'];

                continue;
            }

            $anggotaRombel = $item['anggota_rombel'] ?? [];
            if (empty($anggotaRombel)) {
                continue;
            }

            foreach ($anggotaRombel as $anggota) {
                try {
                    $pdId = $anggota['peserta_didik_id'] ?? null;
                    if (empty($pdId)) {
                        continue;
                    }

                    $siswa = Siswa::where('dapodik_id', $pdId)->first();
                    if (! $siswa) {
                        $errors[] = ['peserta_didik_id' => $pdId, 'error' => 'Siswa belum di-sync, skip anggota'];

                        continue;
                    }

                    $anggotaRombelId = $anggota['anggota_rombel_id'] ?? ('ar_'.$rombelId.'_'.$pdId);
                    $semester = $item['semester_id'] ?? ($tahunPelajaran->semester ?? 'Ganjil');
                    $nomorAbsen = $anggota['nomor_absen'] ?? null;

                    $existing = SiswaKelas::where('siswa_id', $siswa->id)
                        ->where('kelas_id', $kelas->id)
                        ->where('tahun_pelajaran_id', $tahunPelajaran->id)
                        ->where('semester', $semester)
                        ->first();

                    $dataAnggota = $this->trimData([
                        'dapodik_id' => $anggotaRombelId,
                        'siswa_id' => $siswa->id,
                        'kelas_id' => $kelas->id,
                        'tahun_pelajaran_id' => $tahunPelajaran->id,
                        'semester' => $semester,
                        'nomor_absen' => $nomorAbsen ? (int) $nomorAbsen : null,
                        'status' => 'aktif',
                        'tanggal_masuk_kelas' => now()->toDateString(),
                    ]);

                    if ($existing) {
                        $existing->update($dataAnggota);
                        $updated++;
                    } else {
                        SiswaKelas::create($dataAnggota);
                        $inserted++;
                    }
                } catch (\Exception $e) {
                    $errors[] = [
                        'peserta_didik_id' => $anggota['peserta_didik_id'] ?? null,
                        'error' => $e->getMessage(),
                    ];
                }
            }
        }

        $failed = count($errors);
        $total = $inserted + $updated + $failed;

        $message = sprintf('Anggota Kelas: %d baru, %d diperbarui.', $inserted, $updated);

        if ($failed > 0 && $inserted + $updated === 0) {
            return SyncResult::error('anggota_kelas', 'Semua gagal: '.$message, $errors);
        }

        $status = $failed > 0 ? 'partial' : 'success';

        return new SyncResult(
            entity: 'anggota_kelas',
            status: $status,
            total: $total,
            inserted: $inserted,
            updated: $updated,
            failed: $failed,
            errors: $errors,
            message: $message,
            startedAt: $startedAt->toDateTimeString(),
            finishedAt: now()->toDateTimeString(),
        );
    }

    public function syncEkstrakurikuler(): SyncResult
    {
        return SyncResult::success('ekstrakurikuler', message: 'Endpoint ekstrakurikuler tidak tersedia di API Dapodik. Data ekstrakurikuler dikelola internal sekolah.');
    }

    public function syncPengguna(): SyncResult
    {
        $startedAt = now();

        $response = $this->get('/getPengguna', [
            'npsn' => $this->npsn,
        ]);

        if ($response === null) {
            return SyncResult::error('pengguna', 'Tidak dapat terhubung ke server Dapodik.');
        }

        if ($response->failed()) {
            return SyncResult::error('pengguna', 'Gagal fetch data Pengguna: '.$response->status());
        }

        $data = $response->json();
        $allRows = $data['rows'] ?? [];

        if (empty($allRows)) {
            return SyncResult::success('pengguna', message: 'Tidak ada data Pengguna.');
        }

        $totalInserted = 0;
        $totalUpdated = 0;
        $usersCreated = 0;
        $usersUpdated = 0;
        $errors = [];

        foreach ($allRows as $row) {
            try {
                $email = $row['username'] ?? '';
                $nama = $row['nama'] ?? '';
                $peran = $row['peran_id_str'] ?? '';
                $ptkId = $row['ptk_id'] ?? null;
                $pdId = $row['peserta_didik_id'] ?? null;

                if (empty($email)) {
                    $errors[] = ['pengguna_id' => $row['pengguna_id'] ?? null, 'error' => 'Email kosong, skip'];

                    continue;
                }

                $user = User::where('email', $email)->first();

                if ($user) {
                    $user->update($this->trimData(['name' => $nama, 'is_active' => true]));
                    $usersUpdated++;
                } else {
                    $userData = $this->trimData([
                        'name' => $nama,
                        'email' => $email,
                        'password' => Hash::make(Str::random(16)),
                        'is_active' => true,
                    ]);
                    $user = User::create($userData);
                    $usersCreated++;
                }

                $role = $this->mapPeranToRole($peran);
                $user->syncRoles([$role]);

                if (! empty($ptkId) && in_array($role, ['guru', 'kepala_sekolah', 'wakasek_kurikulum', 'wakasek_kesiswaan', 'bendahara', 'admin_sekolah'])) {
                    $pegawai = Pegawai::where('dapodik_id', $ptkId)->first();

                    $jenisKelamin = ($row['jenis_kelamin'] ?? '') === 'P' ? 'P' : 'L';
                    $tanggalLahir = ! empty($row['tanggal_lahir']) ? date('Y-m-d', strtotime($row['tanggal_lahir'])) : now()->subYears(30)->toDateString();
                    $tanggalBergabung = ! empty($row['tanggal_masuk'] ?? '') ? date('Y-m-d', strtotime($row['tanggal_masuk'] ?? '')) : now()->toDateString();

                    $pegawaiData = $this->trimData([
                        'dapodik_id' => $ptkId,
                        'nip' => $row['nip'] ?? null,
                        'nuptk' => $row['nuptk'] ?? null,
                        'nik' => $row['nik'] ?? null,
                        'nama_lengkap' => $nama,
                        'jenis_kelamin' => $jenisKelamin,
                        'tempat_lahir' => $row['tempat_lahir'] ?? '',
                        'tanggal_lahir' => $tanggalLahir,
                        'agama' => $row['agama_id_str'] ?? 'Islam',
                        'email' => $email,
                        'alamat' => $row['alamat'] ?? '',
                        'telepon' => $row['no_hp'] ?: ($row['no_telepon'] ?? ''),
                        'jenis_pegawai' => $row['jenis_ptk_id_str'] ?? 'Guru',
                        'status_kepegawaian' => $row['status_kepegawaian_id_str'] ?? 'Tetap',
                        'pendidikan_terakhir' => $row['pendidikan_terakhir_id_str'] ?? '',
                        'jurusan_pendidikan' => $row['jurusan_pendidikan_terakhir'] ?? '',
                        'tanggal_bergabung' => $tanggalBergabung,
                        'npwp' => $row['npwp'] ?? null,
                        'status' => 'aktif',
                    ]);

                    if ($pegawai) {
                        $pegawai->update(array_filter($pegawaiData, fn ($v) => ! is_null($v)));
                        $totalUpdated++;
                    } else {
                        $pegawai = Pegawai::create(array_filter($pegawaiData, fn ($v) => ! is_null($v)));
                        $totalInserted++;
                    }

                    if (! $pegawai->user_id) {
                        $pegawai->update(['user_id' => $user->id]);
                    }
                } elseif ($role === 'siswa' && ! empty($pdId)) {
                    $siswa = Siswa::where('dapodik_id', $pdId)->first();
                    $nisn = $row['nisn'] ?? '';

                    $siswaData = $this->trimData([
                        'dapodik_id' => $pdId,
                        'nisn' => $nisn ?: null,
                        'nis' => $row['nipd'] ?? $nisn,
                        'nama_lengkap' => $nama,
                        'jenis_kelamin' => ($row['jenis_kelamin'] ?? '') === 'P' ? 'P' : 'L',
                        'tempat_lahir' => $row['tempat_lahir'] ?? '',
                        'tanggal_lahir' => ! empty($row['tanggal_lahir']) ? date('Y-m-d', strtotime($row['tanggal_lahir'])) : now()->subYears(15)->toDateString(),
                        'agama' => $row['agama_id_str'] ?? 'Islam',
                        'alamat' => '',
                        'telepon' => $row['nomor_telepon_seluler'] ?: ($row['nomor_telepon_rumah'] ?? ''),
                        'email' => $email,
                        'status' => 'aktif',
                    ]);

                    if ($siswa) {
                        $siswa->update($siswaData);
                        $totalUpdated++;
                    } else {
                        $siswa = Siswa::create($siswaData);
                        $totalInserted++;
                    }

                    if (! $siswa->user_id) {
                        $siswa->update(['user_id' => $user->id]);
                    }
                } elseif ($role === 'orang_tua') {
                    $orangTuaDapodikId = $row['orang_tua_id'] ?? $row['pengguna_id'] ?? null;
                    $hubungan = $row['hubungan'] ?? 'Ayah';

                    $orangTua = null;
                    if (! empty($orangTuaDapodikId)) {
                        $orangTua = OrangTua::where('dapodik_id', $orangTuaDapodikId)->first();
                    }
                    if (! $orangTua && ! empty($email)) {
                        $orangTua = OrangTua::where('email', $email)->first();
                    }

                    $orangTuaData = $this->trimData([
                        'hubungan' => $hubungan,
                        'nama_lengkap' => $nama,
                        'nik' => $row['nik'] ?? null,
                        'pendidikan' => $row['pendidikan_terakhir_id_str'] ?? '',
                        'pekerjaan' => $row['pekerjaan_id_str'] ?? '',
                        'telepon' => $row['no_hp'] ?: ($row['no_telepon'] ?? ''),
                        'email' => $email,
                        'alamat' => $row['alamat'] ?? '',
                        'is_wali_utama' => false,
                    ]);

                    if (! empty($orangTuaDapodikId)) {
                        $orangTuaData['dapodik_id'] = $orangTuaDapodikId;
                    }

                    if (! empty($pdId)) {
                        $siswa = Siswa::where('dapodik_id', $pdId)->first();
                        if ($siswa) {
                            $orangTuaData['siswa_id'] = $siswa->id;
                            if ($orangTua && ! $orangTua->is_wali_utama) {
                                $existingWali = OrangTua::where('siswa_id', $siswa->id)
                                    ->where('is_wali_utama', true)
                                    ->exists();
                                if (! $existingWali) {
                                    $orangTuaData['is_wali_utama'] = true;
                                }
                            }
                        }
                    }

                    if ($orangTua) {
                        $orangTua->update(array_filter($orangTuaData, fn ($v) => ! is_null($v)));
                        $totalUpdated++;
                    } else {
                        if (! empty($orangTuaData['siswa_id'])) {
                            $orangTua = OrangTua::create($orangTuaData);
                            $totalInserted++;
                        } else {
                            $errors[] = ['pengguna_id' => $row['pengguna_id'] ?? null, 'error' => 'Siswa tidak ditemukan untuk orang tua, skip'];

                            continue;
                        }
                    }

                    if (! $orangTua->user_id) {
                        $orangTua->update(['user_id' => $user->id]);
                    }
                }
            } catch (\Exception $e) {
                $errors[] = [
                    'pengguna_id' => $row['pengguna_id'] ?? null,
                    'email' => $row['username'] ?? '',
                    'error' => $e->getMessage(),
                ];
            }
        }

        $total = count($allRows);
        $failed = count($errors);

        $message = sprintf(
            'Data: %d baru, %d diperbarui. User: %d dibuat, %d diperbarui.',
            $totalInserted,
            $totalUpdated,
            $usersCreated,
            $usersUpdated,
        );

        if ($failed > 0 && $totalInserted + $totalUpdated === 0) {
            return SyncResult::error('pengguna', 'Semua gagal: '.$message, $errors);
        }

        $status = $failed > 0 ? 'partial' : 'success';

        return new SyncResult(
            entity: 'pengguna',
            status: $status,
            total: $total,
            inserted: $totalInserted,
            updated: $totalUpdated,
            failed: $failed,
            errors: $errors,
            message: $message,
            startedAt: $startedAt->toDateTimeString(),
            finishedAt: now()->toDateTimeString(),
        );
    }

    public function syncPesertaDidik(): SyncResult
    {
        $startedAt = now();

        $response = $this->get('/getPesertaDidik', [
            'npsn' => $this->npsn,
        ]);

        if ($response === null) {
            return SyncResult::error('peserta_didik', 'Tidak dapat terhubung ke server Dapodik.');
        }

        if ($response->failed()) {
            return SyncResult::error('peserta_didik', 'Gagal fetch data Peserta Didik: '.$response->status());
        }

        $data = $response->json();
        $allRows = $data['rows'] ?? [];

        if (empty($allRows)) {
            return SyncResult::success('peserta_didik', message: 'Tidak ada data Peserta Didik.');
        }

        $siswaInserted = 0;
        $siswaUpdated = 0;
        $orangTuaInserted = 0;
        $orangTuaUpdated = 0;
        $usersCreated = 0;
        $usersUpdated = 0;
        $errors = [];

        foreach ($allRows as $row) {
            try {
                $nisn = $row['nisn'] ?? '';
                $pdId = $row['peserta_didik_id'] ?? '';
                $nama = $row['nama'] ?? '';
                $email = $row['email'] ?? '';

                if (empty($pdId)) {
                    $errors[] = ['nisn' => $nisn, 'error' => 'peserta_didik_id kosong, skip'];

                    continue;
                }

                $nis = $row['nipd'] ?? $nisn;
                $siswa = Siswa::where('dapodik_id', $pdId)->first();

                $siswaData = $this->trimData([
                    'dapodik_id' => $pdId,
                    'nisn' => $nisn ?: null,
                    'nis' => $nis,
                    'nama_lengkap' => $nama,
                    'jenis_kelamin' => ($row['jenis_kelamin'] ?? '') === 'P' ? 'P' : 'L',
                    'tempat_lahir' => $row['tempat_lahir'] ?? '',
                    'tanggal_lahir' => ! empty($row['tanggal_lahir']) ? $row['tanggal_lahir'] : now()->subYears(15)->toDateString(),
                    'agama' => $row['agama_id_str'] ?? 'Islam',
                    'alamat' => $row['alamat'] ?? '',
                    'telepon' => $row['nomor_telepon_seluler'] ?: ($row['nomor_telepon_rumah'] ?? ''),
                    'email' => $email ?: null,
                    'asal_sekolah' => $row['sekolah_asal'] ?? '',
                    'tanggal_masuk' => $row['tanggal_masuk_sekolah'] ?? now()->toDateString(),
                    'anak_ke' => $row['anak_keberapa'] ?? null,
                    'tinggi_badan' => $row['tinggi_badan'] ?? null,
                    'berat_badan' => $row['berat_badan'] ?? null,
                    'kebutuhan_khusus' => $row['kebutuhan_khusus'] ?? '',
                    'status' => 'aktif',
                ]);

                if ($siswa) {
                    $siswa->update($siswaData);
                    $siswaUpdated++;
                } else {
                    $siswa = Siswa::create($siswaData);
                    $siswaInserted++;
                }

                $userEmail = $email ?: ($nisn ? "siswa.{$nisn}@siakad.sch.id" : '');
                if (! empty($userEmail)) {
                    $user = User::where('email', $userEmail)->first();

                    if ($user) {
                        $user->update($this->trimData([
                            'name' => $nama,
                            'is_active' => true,
                        ]));
                        $usersUpdated++;
                    } else {
                        $userData = $this->trimData([
                            'name' => $nama,
                            'email' => $userEmail,
                            'password' => Hash::make(Str::random(16)),
                            'is_active' => true,
                        ]);
                        $user = User::create($userData);
                        $usersCreated++;
                    }

                    $user->syncRoles(['siswa']);

                    if (! $siswa->user_id) {
                        $siswa->update(['user_id' => $user->id]);
                    }
                }

                $this->syncOrangTuaFromPesertaDidik($row, $siswa, $orangTuaInserted, $orangTuaUpdated);
            } catch (\Exception $e) {
                $errors[] = [
                    'nisn' => $row['nisn'] ?? '',
                    'nama' => $row['nama'] ?? '',
                    'error' => $e->getMessage(),
                ];
            }
        }

        $total = count($allRows);
        $failed = count($errors);
        $inserted = $siswaInserted;
        $updated = $siswaUpdated;

        $message = sprintf(
            'Siswa: %d baru, %d diperbarui. Orang Tua: %d baru, %d diperbarui. User: %d dibuat, %d diperbarui.',
            $siswaInserted,
            $siswaUpdated,
            $orangTuaInserted,
            $orangTuaUpdated,
            $usersCreated,
            $usersUpdated,
        );

        if ($failed > 0 && $inserted + $updated === 0) {
            return SyncResult::error('peserta_didik', 'Semua gagal: '.$message, $errors);
        }

        $status = $failed > 0 ? 'partial' : 'success';

        return new SyncResult(
            entity: 'peserta_didik',
            status: $status,
            total: $total,
            inserted: $inserted,
            updated: $updated,
            failed: $failed,
            errors: $errors,
            message: $message,
            startedAt: $startedAt->toDateTimeString(),
            finishedAt: now()->toDateTimeString(),
        );
    }

    protected function syncOrangTuaFromPesertaDidik(array $row, Siswa $siswa, int &$inserted, int &$updated): void
    {
        $parents = [
            [
                'hubungan' => 'Ayah',
                'nama' => $row['nama_ayah'] ?? '',
                'nik' => $row['nik_ayah'] ?? null,
                'pendidikan' => $row['pendidikan_ayah_id_str'] ?? '',
                'pekerjaan' => $row['pekerjaan_ayah_id_str'] ?? '',
                'penghasilan' => $row['penghasilan_ayah_id_str'] ?? '',
                'dapodik_id_prefix' => 'ayah',
            ],
            [
                'hubungan' => 'Ibu',
                'nama' => $row['nama_ibu'] ?? '',
                'nik' => $row['nik_ibu'] ?? null,
                'pendidikan' => $row['pendidikan_ibu_id_str'] ?? '',
                'pekerjaan' => $row['pekerjaan_ibu_id_str'] ?? '',
                'penghasilan' => $row['penghasilan_ibu_id_str'] ?? '',
                'dapodik_id_prefix' => 'ibu',
            ],
        ];

        $waliNama = $row['nama_wali'] ?? '';
        if (! empty($waliNama)) {
            $parents[] = [
                'hubungan' => 'Wali',
                'nama' => $waliNama,
                'nik' => $row['nik_wali'] ?? null,
                'pendidikan' => $row['pendidikan_wali_id_str'] ?? '',
                'pekerjaan' => $row['pekerjaan_wali_id_str'] ?? '',
                'penghasilan' => $row['penghasilan_wali_id_str'] ?? '',
                'dapodik_id_prefix' => 'wali',
            ];
        }

        foreach ($parents as $parentData) {
            if (empty($parentData['nama'])) {
                continue;
            }

            $dapodikId = ($parentData['dapodik_id_prefix'] ?? '').'_'.($row['peserta_didik_id'] ?? '');

            $orangTua = OrangTua::where('dapodik_id', $dapodikId)->first();
            if (! $orangTua) {
                $orangTua = OrangTua::where('siswa_id', $siswa->id)
                    ->where('hubungan', $parentData['hubungan'])
                    ->first();
            }

            $data = $this->trimData([
                'siswa_id' => $siswa->id,
                'hubungan' => $parentData['hubungan'],
                'nama_lengkap' => $parentData['nama'],
                'nik' => $parentData['nik'],
                'pendidikan' => $parentData['pendidikan'],
                'pekerjaan' => $parentData['pekerjaan'],
                'penghasilan' => $parentData['penghasilan'],
                'dapodik_id' => $dapodikId,
                'is_wali_utama' => $parentData['hubungan'] === 'Ayah',
            ]);

            if ($orangTua) {
                $orangTua->update(array_filter($data, fn ($v) => ! is_null($v)));
                $updated++;
            } else {
                OrangTua::create($data);
                $inserted++;
            }
        }
    }

    protected function trimData(array $data): array
    {
        array_walk_recursive($data, function (&$value) {
            if (is_string($value)) {
                $value = trim($value);
            }
        });

        return $data;
    }

    protected function mapPeranToRole(string $peran): string
    {
        return match ($peran) {
            'PTK' => 'guru',
            'Kepala Sekolah' => 'kepala_sekolah',
            'Bendahara BOS' => 'bendahara',
            'Operator Sekolah' => 'admin_sekolah',
            'Peserta Didik' => 'siswa',
            'Orang Tua/Wali' => 'orang_tua',
            default => 'guru',
        };
    }

    public function logResult(SyncResult $result): DapodikSyncLog
    {
        return DapodikSyncLog::create([
            'entity' => $result->entity,
            'status' => $result->status,
            'total' => $result->total,
            'inserted' => $result->inserted,
            'updated' => $result->updated,
            'failed' => $result->failed,
            'errors' => $result->errors,
            'message' => $result->message,
            'started_at' => $result->startedAt,
            'finished_at' => $result->finishedAt,
        ]);
    }

    public function getConflicts(): array
    {
        $conflicts = [];

        $sekolahConflict = $this->detectSekolahConflicts();
        if (! empty($sekolahConflict)) {
            $conflicts['sekolah'] = $sekolahConflict;
        }

        $kelasConflicts = $this->detectKelasConflicts();
        if (! empty($kelasConflicts)) {
            $conflicts['kelas'] = $kelasConflicts;
        }

        $siswaConflicts = $this->detectSiswaConflicts();
        if (! empty($siswaConflicts)) {
            $conflicts['siswa'] = $siswaConflicts;
        }

        $pegawaiConflicts = $this->detectPegawaiConflicts();
        if (! empty($pegawaiConflicts)) {
            $conflicts['pegawai'] = $pegawaiConflicts;
        }

        return $conflicts;
    }

    public function detectSekolahConflicts(): array
    {
        $response = $this->get('/getSekolah', ['npsn' => $this->npsn]);
        if ($response === null || $response->failed()) {
            return [];
        }

        $data = $response->json();
        $rows = $data['rows'] ?? [];
        if (isset($rows['npsn'])) {
            $rows = [$rows];
        }
        if (empty($rows)) {
            $rows = [$data];
        }

        $conflicts = [];
        $compareFields = ['nama_sekolah' => 'nama', 'alamat' => 'alamat_jalan', 'kota' => 'kabupaten_kota', 'provinsi' => 'provinsi', 'telepon' => 'nomor_telepon', 'email' => 'email'];

        foreach ($rows as $item) {
            $local = Sekolah::where('npsn', $item['npsn'] ?? $this->npsn)->first();
            if (! $local) {
                continue;
            }

            $diffs = [];
            foreach ($compareFields as $localField => $dapodikField) {
                $dapodikValue = trim((string) ($item[$dapodikField] ?? ''));
                $localValue = trim((string) ($local->$localField ?? ''));
                if ($dapodikValue !== $localValue && ! (empty($dapodikValue) && empty($localValue))) {
                    $diffs[$localField] = [
                        'dapodik' => $dapodikValue,
                        'lokal' => $localValue,
                    ];
                }
            }

            if (! empty($diffs)) {
                $conflicts[] = [
                    'id' => $local->npsn,
                    'nama' => $local->nama_sekolah,
                    'perbedaan' => $diffs,
                ];
            }
        }

        return $conflicts;
    }

    public function detectKelasConflicts(): array
    {
        $response = $this->get('/getRombonganBelajar', ['npsn' => $this->npsn]);
        if ($response === null || $response->failed()) {
            return [];
        }

        $data = $response->json();
        $items = $data['rows'] ?? [];
        if (isset($items['rombongan_belajar_id'])) {
            $items = [$items];
        }

        $conflicts = [];
        $compareFields = ['nama_kelas' => 'nama', 'tingkat' => 'tingkat_pendidikan_id'];

        foreach ($items as $item) {
            $rombelId = $item['rombongan_belajar_id'] ?? null;
            if (empty($rombelId)) {
                continue;
            }

            $local = Kelas::where('dapodik_id', $rombelId)->with('jurusan')->first();
            if (! $local) {
                continue;
            }

            $diffs = [];
            foreach ($compareFields as $localField => $dapodikField) {
                $dapodikValue = trim((string) ($item[$dapodikField] ?? ''));
                $localValue = trim((string) ($local->$localField ?? ''));
                if ($dapodikValue !== $localValue && ! (empty($dapodikValue) && empty($localValue))) {
                    $diffs[$localField] = [
                        'dapodik' => $dapodikValue,
                        'lokal' => $localValue,
                    ];
                }
            }

            $dapodikJurusan = trim((string) ($item['jurusan_id_str'] ?? ''));
            $localJurusan = trim((string) ($local->jurusan?->nama ?? ''));
            if ($dapodikJurusan !== $localJurusan && ! (empty($dapodikJurusan) && empty($localJurusan))) {
                $diffs['jurusan'] = [
                    'dapodik' => $dapodikJurusan,
                    'lokal' => $localJurusan,
                ];
            }

            if (! empty($diffs)) {
                $conflicts[] = [
                    'id' => $rombelId,
                    'nama' => $local->nama_kelas,
                    'perbedaan' => $diffs,
                ];
            }
        }

        return $conflicts;
    }

    public function detectSiswaConflicts(): array
    {
        $response = $this->get('/getPesertaDidik', ['npsn' => $this->npsn]);
        if ($response === null || $response->failed()) {
            return [];
        }

        $data = $response->json();
        $rows = $data['rows'] ?? [];

        $conflicts = [];
        $compareFields = ['nama_lengkap' => 'nama', 'nisn' => 'nisn', 'jenis_kelamin' => 'jenis_kelamin', 'tempat_lahir' => 'tempat_lahir', 'agama' => 'agama_id_str'];

        foreach ($rows as $item) {
            $pdId = $item['peserta_didik_id'] ?? null;
            if (empty($pdId)) {
                continue;
            }

            $local = Siswa::where('dapodik_id', $pdId)->first();
            if (! $local) {
                continue;
            }

            $diffs = [];
            foreach ($compareFields as $localField => $dapodikField) {
                $dapodikValue = trim((string) ($item[$dapodikField] ?? ''));
                $localValue = trim((string) ($local->$localField ?? ''));
                if ($dapodikValue !== $localValue && ! (empty($dapodikValue) && empty($localValue))) {
                    $diffs[$localField] = [
                        'dapodik' => $dapodikValue,
                        'lokal' => $localValue,
                    ];
                }
            }

            if (! empty($diffs)) {
                $conflicts[] = [
                    'id' => $pdId,
                    'nama' => $local->nama_lengkap,
                    'perbedaan' => $diffs,
                ];
            }
        }

        return $conflicts;
    }

    public function detectPegawaiConflicts(): array
    {
        $response = $this->get('/getPengguna', ['npsn' => $this->npsn]);
        if ($response === null || $response->failed()) {
            return [];
        }

        $data = $response->json();
        $rows = $data['rows'] ?? [];

        $conflicts = [];
        $compareFields = ['nama_lengkap' => 'nama', 'nuptk' => 'nuptk', 'jenis_kelamin' => 'jenis_kelamin', 'tempat_lahir' => 'tempat_lahir'];

        foreach ($rows as $item) {
            $ptkId = $item['ptk_id'] ?? null;
            if (empty($ptkId)) {
                continue;
            }

            $local = Pegawai::where('dapodik_id', $ptkId)->first();
            if (! $local) {
                continue;
            }

            $diffs = [];
            foreach ($compareFields as $localField => $dapodikField) {
                $dapodikValue = trim((string) ($item[$dapodikField] ?? ''));
                $localValue = trim((string) ($local->$localField ?? ''));
                if ($dapodikValue !== $localValue && ! (empty($dapodikValue) && empty($localValue))) {
                    $diffs[$localField] = [
                        'dapodik' => $dapodikValue,
                        'lokal' => $localValue,
                    ];
                }
            }

            if (! empty($diffs)) {
                $conflicts[] = [
                    'id' => $ptkId,
                    'nama' => $local->nama_lengkap,
                    'perbedaan' => $diffs,
                ];
            }
        }

        return $conflicts;
    }

    protected function get(string $endpoint, array $query = []): ?Response
    {
        $url = rtrim($this->baseUrl, '/').'/'.ltrim($endpoint, '/');

        if (! empty($query)) {
            $url .= '?'.http_build_query($query);
        }

        $lock = Cache::lock('dapodik_rate_limit', 60);
        $lock->block(5);

        try {
            return Http::timeout($this->timeout)
                ->withToken($this->apiKey)
                ->withOptions(['delay' => 200])
                ->retry($this->retry, 1000, function ($exception) {
                    if ($exception instanceof RequestException && $exception->response?->status() === 429) {
                        return true;
                    }

                    return $exception instanceof ConnectionException;
                }, false)
                ->get($url);
        } catch (RequestException $e) {
            return $e->response ?? null;
        } catch (\Exception $e) {
            return null;
        } finally {
            $lock?->release();
        }
    }
}
