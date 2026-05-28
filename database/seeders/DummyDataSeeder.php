<?php

namespace Database\Seeders;

use App\Models\AbsensiPegawai;
use App\Models\AbsensiSiswa;
use App\Models\DetailGaji;
use App\Models\Ekstrakurikuler;
use App\Models\GajiPegawai;
use App\Models\JadwalPelajaran;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\KomponenGaji;
use App\Models\Kurikulum;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\OrangTua;
use App\Models\Pegawai;
use App\Models\PembayaranSpp;
use App\Models\Rapor;
use App\Models\RekapNilai;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\SiswaEkskul;
use App\Models\TagihanSpp;
use App\Models\TahunPelajaran;
use App\Models\TarifSpp;
use App\Models\TemplateRapor;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate tables in reverse dependency order
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Rapor::truncate();
        TemplateRapor::truncate();
        DetailGaji::truncate();
        GajiPegawai::truncate();
        KomponenGaji::truncate();
        PembayaranSpp::truncate();
        TagihanSpp::truncate();
        TarifSpp::truncate();
        RekapNilai::truncate();
        Nilai::truncate();
        AbsensiPegawai::truncate();
        AbsensiSiswa::truncate();
        JadwalPelajaran::truncate();
        SiswaEkskul::truncate();
        Ekstrakurikuler::truncate();
        OrangTua::truncate();
        Siswa::truncate();
        Pegawai::truncate();
        MataPelajaran::truncate();
        Kelas::truncate();
        Kurikulum::truncate();
        TahunPelajaran::truncate();
        Sekolah::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        echo "🏫 Seeding Sekolah...\n";
        $sekolah = Sekolah::create([
            'npsn' => '20100001',
            'nama_sekolah' => 'SMA Negeri 1 Jakarta',
            'jenjang' => 'SMA',
            'alamat' => 'Jl. Pendidikan No. 1, Menteng',
            'kota' => 'Jakarta Pusat',
            'provinsi' => 'DKI Jakarta',
            'kode_pos' => '10310',
            'telepon' => '021-3901234',
            'email' => 'sman1jakarta@sch.id',
            'website' => 'https://sman1jakarta.sch.id',
            'kepala_sekolah' => 'Dr. Ahmad Fauzi, M.Pd.',
            'nip_kepala' => '196505121990031004',
            'akreditasi' => 'A',
        ]);

        echo "📅 Seeding Tahun Pelajaran...\n";
        $tp2023 = TahunPelajaran::create([
            'nama' => '2023/2024',
            'tanggal_mulai' => '2023-07-17',
            'tanggal_selesai' => '2024-06-15',
            'is_aktif' => false,
            'semester_aktif' => '2',
        ]);
        $tp2024 = TahunPelajaran::create([
            'nama' => '2024/2025',
            'tanggal_mulai' => '2024-07-15',
            'tanggal_selesai' => '2025-06-14',
            'is_aktif' => true,
            'semester_aktif' => '1',
        ]);

        echo "📚 Seeding Kurikulum...\n";
        $k13 = Kurikulum::create([
            'nama' => 'Kurikulum 2013',
            'kode' => 'K13',
            'deskripsi' => 'Kurikulum 2013 revisi 2018',
            'tipe_penilaian' => 'KKM',
            'tipe_rapor' => 'A',
            'komponen_nilai' => json_encode(['UH1', 'UH2', 'UTS', 'UAS', 'Tugas']),
            'bobot_nilai' => json_encode(['UH' => 30, 'UTS' => 20, 'UAS' => 30, 'Tugas' => 20]),
            'is_active' => true,
        ]);
        $kurmer = Kurikulum::create([
            'nama' => 'Kurikulum Merdeka',
            'kode' => 'KURMER',
            'deskripsi' => 'Kurikulum Merdeka dengan CP dan P5',
            'tipe_penilaian' => 'CP',
            'tipe_rapor' => 'B',
            'komponen_nilai' => json_encode(['Formatif', 'Sumatif', 'Proyek']),
            'bobot_nilai' => json_encode(['Formatif' => 40, 'Sumatif' => 40, 'Proyek' => 20]),
            'is_active' => true,
        ]);

        echo "🏫 Seeding Kelas...\n";
        $this->call(JurusanSeeder::class);
        $kelasList = [];
        $tingkatMap = [
            10 => ['IPA 1', 'IPA 2', 'IPS 1', 'IPS 2'],
            11 => ['IPA 1', 'IPA 2', 'IPS 1', 'IPS 2'],
            12 => ['IPA 1', 'IPA 2', 'IPS 1', 'IPS 2'],
        ];
        foreach ($tingkatMap as $tingkat => $jurusanList) {
            foreach ($jurusanList as $jurusan) {
                $jurusanNama = explode(' ', $jurusan)[0];
                $jurusanRecord = Jurusan::where('nama', $jurusanNama)->first();
                $kelasList[] = Kelas::create([
                    'tahun_pelajaran_id' => $tp2024->id,
                    'kurikulum_id' => $kurmer->id,
                    'nama_kelas' => "{$tingkat} {$jurusan}",
                    'tingkat' => $tingkat,
                    'jurusan_id' => $jurusanRecord?->id,
                    'kapasitas' => 36,
                    'ruangan' => "R{$tingkat}{$jurusan[0]}",
                ]);
            }
        }

        echo "📖 Seeding Mata Pelajaran...\n";
        $mapelList = [
            ['kode' => 'MTK', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => 10, 'jam_per_minggu' => 4, 'kkm' => 75],
            ['kode' => 'BIN', 'nama' => 'Bahasa Indonesia', 'kelompok' => 'A', 'tingkat' => 10, 'jam_per_minggu' => 4, 'kkm' => 75],
            ['kode' => 'BIG', 'nama' => 'Bahasa Inggris', 'kelompok' => 'A', 'tingkat' => 10, 'jam_per_minggu' => 3, 'kkm' => 75],
            ['kode' => 'FIS', 'nama' => 'Fisika', 'kelompok' => 'B', 'tingkat' => 10, 'jam_per_minggu' => 3, 'kkm' => 75],
            ['kode' => 'KIM', 'nama' => 'Kimia', 'kelompok' => 'B', 'tingkat' => 10, 'jam_per_minggu' => 3, 'kkm' => 75],
            ['kode' => 'BIO', 'nama' => 'Biologi', 'kelompok' => 'B', 'tingkat' => 10, 'jam_per_minggu' => 3, 'kkm' => 75],
            ['kode' => 'SEJ', 'nama' => 'Sejarah Indonesia', 'kelompok' => 'A', 'tingkat' => 10, 'jam_per_minggu' => 2, 'kkm' => 75],
            ['kode' => 'PKN', 'nama' => 'Pendidikan Kewarganegaraan', 'kelompok' => 'A', 'tingkat' => 10, 'jam_per_minggu' => 2, 'kkm' => 75],
            ['kode' => 'AGM', 'nama' => 'Pendidikan Agama Islam', 'kelompok' => 'A', 'tingkat' => 10, 'jam_per_minggu' => 3, 'kkm' => 75],
            ['kode' => 'SEN', 'nama' => 'Seni Budaya', 'kelompok' => 'B', 'tingkat' => 10, 'jam_per_minggu' => 2, 'kkm' => 75],
            ['kode' => 'PJK', 'nama' => 'Pendidikan Jasmani', 'kelompok' => 'B', 'tingkat' => 10, 'jam_per_minggu' => 2, 'kkm' => 75],
            ['kode' => 'PRA', 'nama' => 'Prakarya', 'kelompok' => 'B', 'tingkat' => 10, 'jam_per_minggu' => 2, 'kkm' => 75],
            ['kode' => 'INF', 'nama' => 'Informatika', 'kelompok' => 'B', 'tingkat' => 10, 'jam_per_minggu' => 2, 'kkm' => 75],
        ];
        $mapelIds = [];
        foreach ($mapelList as $m) {
            $mapel = MataPelajaran::create([
                'kurikulum_id' => $kurmer->id,
                'kode' => $m['kode'],
                'nama' => $m['nama'],
                'kelompok' => $m['kelompok'],
                'tingkat' => $m['tingkat'],
                'jam_per_minggu' => $m['jam_per_minggu'],
                'kkm' => $m['kkm'],
                'is_active' => true,
            ]);
            $mapelIds[$m['kode']] = $mapel->id;
        }

        echo "👨‍🏫 Seeding Pegawai (Guru & Staff)...\n";
        $guruNames = [
            ['nama' => 'Drs. Budi Santoso, M.Pd.', 'jk' => 'L', 'jabatan' => 'Wali Kelas 10 IPA 1', 'jenis' => 'Guru', 'status' => 'PNS'],
            ['nama' => 'Siti Rahayu, S.Pd.', 'jk' => 'P', 'jabatan' => 'Wali Kelas 10 IPA 2', 'jenis' => 'Guru', 'status' => 'PNS'],
            ['nama' => 'Ahmad Hidayat, M.Si.', 'jk' => 'L', 'jabatan' => 'Wali Kelas 10 IPS 1', 'jenis' => 'Guru', 'status' => 'PPPK'],
            ['nama' => 'Dewi Lestari, S.Pd.', 'jk' => 'P', 'jabatan' => 'Wali Kelas 10 IPS 2', 'jenis' => 'Guru', 'status' => 'PNS'],
            ['nama' => 'Ir. Joko Widodo, M.Pd.', 'jk' => 'L', 'jabatan' => 'Wali Kelas 11 IPA 1', 'jenis' => 'Guru', 'status' => 'PNS'],
            ['nama' => 'Rina Susanti, S.Pd.', 'jk' => 'P', 'jabatan' => 'Wali Kelas 11 IPA 2', 'jenis' => 'Guru', 'status' => 'Honorer'],
            ['nama' => 'Hendra Gunawan, M.Pd.', 'jk' => 'L', 'jabatan' => 'Wali Kelas 11 IPS 1', 'jenis' => 'Guru', 'status' => 'PNS'],
            ['nama' => 'Nurhaliza, S.Pd.', 'jk' => 'P', 'jabatan' => 'Wali Kelas 11 IPS 2', 'jenis' => 'Guru', 'status' => 'PNS'],
            ['nama' => 'Dr. Surya Pratama, M.Si.', 'jk' => 'L', 'jabatan' => 'Wali Kelas 12 IPA 1', 'jenis' => 'Guru', 'status' => 'PNS'],
            ['nama' => 'Maya Sari, S.Pd.', 'jk' => 'P', 'jabatan' => 'Wali Kelas 12 IPA 2', 'jenis' => 'Guru', 'status' => 'PPPK'],
            ['nama' => 'Agus Setiawan, M.Pd.', 'jk' => 'L', 'jabatan' => 'Wali Kelas 12 IPS 1', 'jenis' => 'Guru', 'status' => 'PNS'],
            ['nama' => 'Lina Marlina, S.Pd.', 'jk' => 'P', 'jabatan' => 'Wali Kelas 12 IPS 2', 'jenis' => 'Guru', 'status' => 'PNS'],
            ['nama' => 'Pak Slamet', 'jk' => 'L', 'jabatan' => 'Guru Olahraga', 'jenis' => 'Guru', 'status' => 'Honorer'],
            ['nama' => 'Bu Kartini', 'jk' => 'P', 'jabatan' => 'Guru Seni Budaya', 'jenis' => 'Guru', 'status' => 'Honorer'],
        ];
        $staffNames = [
            ['nama' => 'Tata Usaha 1', 'jk' => 'L', 'jabatan' => 'Kepala TU', 'jenis' => 'Tenaga Kependidikan', 'status' => 'PNS'],
            ['nama' => 'Tata Usaha 2', 'jk' => 'P', 'jabatan' => 'Staf TU', 'jenis' => 'Tenaga Kependidikan', 'status' => 'Honorer'],
        ];

        $pegawaiIds = [];
        foreach (array_merge($guruNames, $staffNames) as $i => $p) {
            $pegawai = Pegawai::create([
                'nip' => '19'.str_pad($i + 1, 14, '0', STR_PAD_LEFT),
                'nik' => '3201'.str_pad($i + 1, 12, '0', STR_PAD_LEFT),
                'nama_lengkap' => $p['nama'],
                'jenis_kelamin' => $p['jk'],
                'tempat_lahir' => fake()->city(),
                'tanggal_lahir' => fake()->dateTimeBetween('-55 years', '-25 years')->format('Y-m-d'),
                'agama' => fake()->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha']),
                'alamat' => fake()->address(),
                'telepon' => '08'.fake()->numerify('##########'),
                'email' => strtolower(str_replace(' ', '.', preg_replace('/[^a-zA-Z\s]/', '', $p['nama']))).'@siakad.sch.id',
                'jenis_pegawai' => $p['jenis'],
                'status_kepegawaian' => $p['status'],
                'pendidikan_terakhir' => fake()->randomElement(['S1', 'S2', 'S3']),
                'tanggal_bergabung' => fake()->dateTimeBetween('-20 years', '-1 years')->format('Y-m-d'),
                'status' => 'Aktif',
            ]);
            $pegawaiIds[] = $pegawai->id;
        }

        echo "👤 Seeding Siswa (50 siswa)...\n";
        $siswaNames = [
            'Muhammad Rizki Pratama', 'Aisyah Putri Rahayu', 'Ahmad Fauzan Hakim', 'Nurhaliza Safitri',
            'Budi Setiawan', 'Siti Aminah', 'Rizal Fadillah', 'Dewi Sartika',
            'Andi Wijaya', 'Putri Handayani', 'Fajar Nugroho', 'Maya Anggraini',
            'Dimas Ardiansyah', 'Ratna Dewi', 'Hendra Kurniawan', 'Lina Marlina',
            'Yoga Pratama', 'Anisa Fitri', 'Rendi Saputra', 'Fitriani Sari',
            'Galih Prasetyo', 'Indah Permata', 'Ilham Maulana', 'Sari Wulandari',
            'Bayu Aji', 'Nisa Amelia', 'Raka Aditya', 'Dina Oktavia',
            'Teguh Prabowo', 'Winda Sari', 'Aldi Firmansyah', 'Rina Susanti',
            'Farhan Maulana', 'Lestari Dewi', 'Irfan Hakim', 'Mega Putri',
            'Rizky Ramadhan', 'Ani Rahayu', 'Doni Saputra', 'Yuni Astuti',
            'Agus Salim', 'Diana Putri', 'Eko Prasetyo', 'Rini Wulandari',
            'Fikri Hidayat', 'Nurul Aini', 'Hadi Sucipto', 'Sri Mulyani',
            'Joko Susilo', 'Tari Anggraini',
        ];
        $siswaIds = [];
        foreach ($siswaNames as $i => $nama) {
            $kelas = $kelasList[array_rand($kelasList)];
            $siswa = Siswa::create([
                'nisn' => '00'.str_pad($i + 1, 8, '0', STR_PAD_LEFT),
                'nis' => str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'nama_lengkap' => $nama,
                'nama_panggilan' => explode(' ', $nama)[0],
                'jenis_kelamin' => in_array(explode(' ', $nama)[0], ['Muhammad', 'Ahmad', 'Budi', 'Rizal', 'Andi', 'Fajar', 'Dimas', 'Hendra', 'Yoga', 'Rendi', 'Galih', 'Ilham', 'Bayu', 'Raka', 'Teguh', 'Aldi', 'Farhan', 'Irfan', 'Rizky', 'Doni', 'Agus', 'Eko', 'Fikri', 'Hadi', 'Joko']) ? 'L' : 'P',
                'tempat_lahir' => fake()->city(),
                'tanggal_lahir' => fake()->dateTimeBetween('-18 years', '-15 years')->format('Y-m-d'),
                'agama' => fake()->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha']),
                'alamat' => fake()->address(),
                'telepon' => '08'.fake()->numerify('##########'),
                'anak_ke' => fake()->numberBetween(1, 4),
                'jumlah_saudara' => fake()->numberBetween(0, 3),
                'tinggi_badan' => fake()->numberBetween(150, 180),
                'berat_badan' => fake()->numberBetween(45, 75),
                'golongan_darah' => fake()->randomElement(['A', 'B', 'AB', 'O']),
                'asal_sekolah' => fake()->randomElement(['SMP Negeri 1 Jakarta', 'SMP Negeri 5 Jakarta', 'SMP Islam Al-Azhar']),
                'tanggal_masuk' => '2024-07-15',
                'status' => 'Aktif',
            ]);
            $siswaIds[] = $siswa->id;

            // Orang Tua
            OrangTua::create([
                'siswa_id' => $siswa->id,
                'hubungan' => 'Ayah',
                'nama_lengkap' => 'Bpk. '.fake()->name('male'),
                'pekerjaan' => fake()->randomElement(['PNS', 'Wiraswasta', 'Karyawan Swasta', 'Petani', 'Pedagang']),
                'telepon' => '08'.fake()->numerify('##########'),
                'is_wali_utama' => true,
            ]);
            OrangTua::create([
                'siswa_id' => $siswa->id,
                'hubungan' => 'Ibu',
                'nama_lengkap' => 'Ibu. '.fake()->name('female'),
                'pekerjaan' => fake()->randomElement(['Ibu Rumah Tangga', 'PNS', 'Guru', 'Wiraswasta']),
                'telepon' => '08'.fake()->numerify('##########'),
                'is_wali_utama' => false,
            ]);
        }

        echo "🏃 Seeding Ekstrakurikuler...\n";
        $ekskulList = [
            ['nama' => 'Pramuka', 'pembina' => $pegawaiIds[0], 'hari' => 'Jumat', 'tempat' => 'Lapangan'],
            ['nama' => 'Basket', 'pembina' => $pegawaiIds[12], 'hari' => 'Sabtu', 'tempat' => 'Lapangan Basket'],
            ['nama' => 'Futsal', 'pembina' => $pegawaiIds[12], 'hari' => 'Kamis', 'tempat' => 'Lapangan Futsal'],
            ['nama' => 'Seni Tari', 'pembina' => $pegawaiIds[13], 'hari' => 'Rabu', 'tempat' => 'Aula'],
            ['nama' => 'Robotika', 'pembina' => $pegawaiIds[3], 'hari' => 'Selasa', 'tempat' => 'Lab Komputer'],
            ['nama' => 'English Club', 'pembina' => $pegawaiIds[1], 'hari' => 'Senin', 'tempat' => 'Ruang Bahasa'],
            ['nama' => 'PMR', 'pembina' => $pegawaiIds[5], 'hari' => 'Jumat', 'tempat' => 'UKS'],
        ];
        $ekskulIds = [];
        foreach ($ekskulList as $e) {
            $ekskul = Ekstrakurikuler::create([
                'nama' => $e['nama'],
                'pembina_id' => $e['pembina'],
                'deskripsi' => 'Kegiatan ekstrakurikuler '.$e['nama'],
                'hari' => $e['hari'],
                'jam_mulai' => '15:00:00',
                'jam_selesai' => '17:00:00',
                'tempat' => $e['tempat'],
                'kuota' => 30,
                'is_active' => true,
            ]);
            $ekskulIds[] = $ekskul->id;
        }

        echo "📋 Seeding Siswa Ekskul...\n";
        foreach ($siswaIds as $siswaId) {
            $randomEkskul = array_rand($ekskulIds, fake()->numberBetween(1, 3));
            if (! is_array($randomEkskul)) {
                $randomEkskul = [$randomEkskul];
            }
            foreach ($randomEkskul as $ekskulIdx) {
                SiswaEkskul::create([
                    'siswa_id' => $siswaId,
                    'ekstrakurikuler_id' => $ekskulIds[$ekskulIdx],
                    'tahun_pelajaran_id' => $tp2024->id,
                    'semester' => '1',
                    'nilai' => fake()->randomElement(['Sangat Baik', 'Baik', 'Cukup']),
                    'deskripsi' => fake()->optional()->sentence(),
                ]);
            }
        }

        echo "📝 Seeding Jadwal Pelajaran...\n";
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        foreach ($kelasList as $kelas) {
            $mapelKelas = array_slice($mapelIds, 0, fake()->numberBetween(6, 10));
            foreach ($mapelKelas as $kode => $mapelId) {
                $hari = fake()->randomElement($hariList);
                $jamMulai = fake()->numberBetween(1, 7);
                JadwalPelajaran::create([
                    'kelas_id' => $kelas->id,
                    'mata_pelajaran_id' => $mapelId,
                    'pegawai_id' => $pegawaiIds[array_rand($pegawaiIds)],
                    'tahun_pelajaran_id' => $tp2024->id,
                    'semester' => '1',
                    'hari' => $hari,
                    'jam_ke_mulai' => $jamMulai,
                    'jam_ke_selesai' => $jamMulai + 1,
                    'ruangan' => $kelas->ruangan,
                ]);
            }
        }

        echo "📊 Seeding Absensi Siswa...\n";
        $statusAbsensi = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Sakit', 'Izin', 'Alpa'];
        foreach ($siswaIds as $siswaId) {
            $siswaKelas = $kelasList[array_rand($kelasList)];
            for ($day = 1; $day <= 20; $day++) {
                AbsensiSiswa::create([
                    'siswa_id' => $siswaId,
                    'kelas_id' => $siswaKelas->id,
                    'mata_pelajaran_id' => null,
                    'tahun_pelajaran_id' => $tp2024->id,
                    'tanggal' => '2024-'.str_pad(fake()->numberBetween(7, 12), 2, '0', STR_PAD_LEFT).'-'.str_pad($day, 2, '0', STR_PAD_LEFT),
                    'jam_ke' => null,
                    'status' => fake()->randomElement($statusAbsensi),
                    'dicatat_oleh' => 1,
                ]);
            }
        }

        echo "👨‍💼 Seeding Absensi Pegawai...\n";
        foreach ($pegawaiIds as $pegawaiId) {
            for ($day = 1; $day <= 20; $day++) {
                $status = fake()->randomElement(['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Sakit', 'Izin']);
                AbsensiPegawai::create([
                    'pegawai_id' => $pegawaiId,
                    'tanggal' => '2024-'.str_pad(fake()->numberBetween(7, 12), 2, '0', STR_PAD_LEFT).'-'.str_pad($day, 2, '0', STR_PAD_LEFT),
                    'jam_masuk' => $status === 'Hadir' ? '07:'.str_pad(fake()->numberBetween(0, 30), 2, '0', STR_PAD_LEFT).':00' : null,
                    'jam_keluar' => $status === 'Hadir' ? '15:'.str_pad(fake()->numberBetween(0, 30), 2, '0', STR_PAD_LEFT).':00' : null,
                    'status' => $status,
                    'keterlambatan_menit' => $status === 'Hadir' && fake()->boolean(20) ? fake()->numberBetween(5, 30) : 0,
                    'sumber' => 'Manual',
                    'dicatat_oleh' => 1,
                ]);
            }
        }

        echo "📈 Seeding Nilai & Rekap Nilai...\n";
        foreach ($siswaIds as $siswaId) {
            $siswaKelas = $kelasList[array_rand($kelasList)];
            foreach ($mapelIds as $kode => $mapelId) {
                foreach (['UH1', 'UH2', 'UTS', 'UAS', 'Tugas'] as $komponen) {
                    Nilai::create([
                        'siswa_id' => $siswaId,
                        'mata_pelajaran_id' => $mapelId,
                        'kelas_id' => $siswaKelas->id,
                        'tahun_pelajaran_id' => $tp2024->id,
                        'semester' => '1',
                        'komponen' => $komponen,
                        'nilai' => fake()->numberBetween(60, 100),
                        'bobot' => fake()->numberBetween(10, 30),
                        'input_oleh' => 1,
                    ]);
                }

                $nilaiAkhir = fake()->numberBetween(65, 98);
                $predikat = match (true) {
                    $nilaiAkhir >= 90 => 'A',
                    $nilaiAkhir >= 80 => 'B',
                    $nilaiAkhir >= 70 => 'C',
                    default => 'D',
                };
                RekapNilai::create([
                    'siswa_id' => $siswaId,
                    'mata_pelajaran_id' => $mapelId,
                    'kelas_id' => $siswaKelas->id,
                    'tahun_pelajaran_id' => $tp2024->id,
                    'semester' => '1',
                    'nilai_pengetahuan' => fake()->numberBetween(65, 98),
                    'nilai_keterampilan' => fake()->numberBetween(65, 98),
                    'nilai_sikap_spiritual' => fake()->randomElement(['A', 'B', 'C']),
                    'nilai_sikap_sosial' => fake()->randomElement(['A', 'B', 'C']),
                    'nilai_akhir' => $nilaiAkhir,
                    'predikat' => $predikat,
                    'deskripsi' => fake()->sentence(),
                    'tuntas' => $nilaiAkhir >= 75,
                ]);
            }
        }

        echo "💰 Seeding Tarif SPP, Tagihan & Pembayaran...\n";
        $tarif10 = TarifSpp::create([
            'tahun_pelajaran_id' => $tp2024->id,
            'tingkat' => 10,
            'nama_tarif' => 'Reguler Kelas 10',
            'nominal' => 500000,
            'keterangan' => 'SPP bulanan kelas 10',
        ]);
        $tarif11 = TarifSpp::create([
            'tahun_pelajaran_id' => $tp2024->id,
            'tingkat' => 11,
            'nama_tarif' => 'Reguler Kelas 11',
            'nominal' => 550000,
            'keterangan' => 'SPP bulanan kelas 11',
        ]);
        $tarif12 = TarifSpp::create([
            'tahun_pelajaran_id' => $tp2024->id,
            'tingkat' => 12,
            'nama_tarif' => 'Reguler Kelas 12',
            'nominal' => 600000,
            'keterangan' => 'SPP bulanan kelas 12',
        ]);

        $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $kwitansiCounter = 1;
        foreach ($siswaIds as $siswaId) {
            $tarif = fake()->randomElement([$tarif10, $tarif11, $tarif12]);
            for ($bulan = 7; $bulan <= 12; $bulan++) {
                $tagihan = TagihanSpp::create([
                    'siswa_id' => $siswaId,
                    'tahun_pelajaran_id' => $tp2024->id,
                    'bulan' => $bulan,
                    'tahun' => 2024,
                    'tarif_spp_id' => $tarif->id,
                    'nominal_tagihan' => $tarif->nominal,
                    'diskon' => 0,
                    'denda' => 0,
                    'nominal_akhir' => $tarif->nominal,
                    'status' => fake()->randomElement(['Lunas', 'Lunas', 'Lunas', 'Belum Lunas']),
                    'tanggal_jatuh_tempo' => '2024-'.str_pad($bulan, 2, '0', STR_PAD_LEFT).'-10',
                ]);

                if ($tagihan->status === 'Lunas') {
                    PembayaranSpp::create([
                        'tagihan_spp_id' => $tagihan->id,
                        'siswa_id' => $siswaId,
                        'nomor_kwitansi' => 'SPP-2024-'.str_pad($kwitansiCounter++, 5, '0', STR_PAD_LEFT),
                        'tanggal_bayar' => '2024-'.str_pad($bulan, 2, '0', STR_PAD_LEFT).'-'.str_pad(fake()->numberBetween(1, 10), 2, '0', STR_PAD_LEFT),
                        'nominal_bayar' => $tarif->nominal,
                        'metode_bayar' => fake()->randomElement(['Tunai', 'Transfer', 'QRIS']),
                        'diterima_oleh' => 1,
                    ]);
                }
            }
        }

        echo "💼 Seeding Komponen Gaji, Gaji Pegawai & Detail...\n";
        $komponenList = [
            ['nama' => 'Gaji Pokok', 'tipe' => 'Penghasilan', 'kategori' => 'Tetap'],
            ['nama' => 'Tunjangan Fungsional', 'tipe' => 'Penghasilan', 'kategori' => 'Tetap'],
            ['nama' => 'Tunjangan Kehadiran', 'tipe' => 'Penghasilan', 'kategori' => 'Variabel'],
            ['nama' => 'Uang Makan', 'tipe' => 'Penghasilan', 'kategori' => 'Tetap'],
            ['nama' => 'PPh 21', 'tipe' => 'Potongan', 'kategori' => 'Pajak'],
            ['nama' => 'BPJS Kesehatan', 'tipe' => 'Potongan', 'kategori' => 'BPJS'],
            ['nama' => 'BPJS Ketenagakerjaan', 'tipe' => 'Potongan', 'kategori' => 'BPJS'],
        ];
        $komponenIds = [];
        foreach ($komponenList as $k) {
            $komponen = KomponenGaji::create([
                'nama' => $k['nama'],
                'tipe' => $k['tipe'],
                'kategori' => $k['kategori'],
                'is_active' => true,
            ]);
            $komponenIds[$k['nama']] = $komponen->id;
        }

        foreach ($pegawaiIds as $pegawaiId) {
            $gajiPokok = fake()->randomElement([3000000, 3500000, 4000000, 4500000, 5000000]);
            $tunjanganFungsional = fake()->randomElement([500000, 750000, 1000000]);
            $tunjanganKehadiran = 300000;
            $uangMakan = 500000;
            $totalPenghasilan = $gajiPokok + $tunjanganFungsional + $tunjanganKehadiran + $uangMakan;

            $pph21 = (int) ($totalPenghasilan * 0.05);
            $bpjsKes = (int) ($totalPenghasilan * 0.01);
            $bpjsKet = (int) ($totalPenghasilan * 0.02);
            $totalPotongan = $pph21 + $bpjsKes + $bpjsKet;
            $gajiBersih = $totalPenghasilan - $totalPotongan;

            $gaji = GajiPegawai::create([
                'pegawai_id' => $pegawaiId,
                'periode_bulan' => 10,
                'periode_tahun' => 2024,
                'total_penghasilan' => $totalPenghasilan,
                'total_potongan' => $totalPotongan,
                'gaji_bersih' => $gajiBersih,
                'status' => 'Dibayar',
                'tanggal_bayar' => '2024-10-25',
                'metode_bayar' => 'Transfer',
                'dibuat_oleh' => 1,
            ]);

            DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponenIds['Gaji Pokok'], 'nominal' => $gajiPokok]);
            DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponenIds['Tunjangan Fungsional'], 'nominal' => $tunjanganFungsional]);
            DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponenIds['Tunjangan Kehadiran'], 'nominal' => $tunjanganKehadiran]);
            DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponenIds['Uang Makan'], 'nominal' => $uangMakan]);
            DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponenIds['PPh 21'], 'nominal' => $pph21]);
            DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponenIds['BPJS Kesehatan'], 'nominal' => $bpjsKes]);
            DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponenIds['BPJS Ketenagakerjaan'], 'nominal' => $bpjsKet]);
        }

        echo "📄 Seeding Template Rapor & Rapor...\n";
        $templateA = TemplateRapor::create([
            'kurikulum_id' => $k13->id,
            'tipe' => 'A',
            'nama' => 'Template Rapor K-13',
            'jenjang' => 'SMA',
            'template_path' => 'admin.rapor.pdf.tipe-a',
            'konfigurasi' => json_encode(['kkm' => 75, 'predikat' => ['A', 'B', 'C', 'D']]),
            'is_active' => true,
        ]);
        $templateB = TemplateRapor::create([
            'kurikulum_id' => $kurmer->id,
            'tipe' => 'B',
            'nama' => 'Template Rapor Kurikulum Merdeka',
            'jenjang' => 'SMA',
            'template_path' => 'admin.rapor.pdf.tipe-b',
            'konfigurasi' => json_encode(['predikat' => ['Sangat Baik', 'Baik', 'Cukup', 'Perlu Bimbingan']]),
            'is_active' => true,
        ]);

        // Create rapor for first 10 students
        foreach (array_slice($siswaIds, 0, 10) as $siswaId) {
            $siswaKelas = $kelasList[array_rand($kelasList)];
            Rapor::create([
                'siswa_id' => $siswaId,
                'kelas_id' => $siswaKelas->id,
                'tahun_pelajaran_id' => $tp2024->id,
                'semester' => '1',
                'template_rapor_id' => $templateB->id,
                'total_kehadiran_hadir' => fake()->numberBetween(80, 100),
                'total_kehadiran_sakit' => fake()->numberBetween(0, 5),
                'total_kehadiran_izin' => fake()->numberBetween(0, 3),
                'total_kehadiran_alpa' => fake()->numberBetween(0, 2),
                'total_hari_efektif' => 100,
                'catatan_wali_kelas' => fake()->optional()->sentence(),
                'prestasi' => fake()->optional()->sentence(),
                'ekstra_kurikuler' => null,
                'status' => 'Draft',
            ]);
        }

        echo "✅ Dummy data seeding completed!\n";
        echo "📊 Summary:\n";
        echo "   - Sekolah: 1\n";
        echo "   - Tahun Pelajaran: 2\n";
        echo "   - Kurikulum: 2\n";
        echo "   - Kelas: 12\n";
        echo "   - Mata Pelajaran: 13\n";
        echo "   - Pegawai: 16\n";
        echo "   - Siswa: 50\n";
        echo "   - Orang Tua: 100\n";
        echo "   - Ekstrakurikuler: 7\n";
        echo "   - Siswa Ekskul: ~100\n";
        echo "   - Jadwal Pelajaran: ~100\n";
        echo "   - Absensi Siswa: ~1000\n";
        echo "   - Absensi Pegawai: ~320\n";
        echo "   - Nilai: ~3250\n";
        echo "   - Rekap Nilai: ~650\n";
        echo "   - Tarif SPP: 3\n";
        echo "   - Tagihan SPP: ~300\n";
        echo "   - Pembayaran SPP: ~225\n";
        echo "   - Komponen Gaji: 7\n";
        echo "   - Gaji Pegawai: 16\n";
        echo "   - Detail Gaji: 112\n";
        echo "   - Template Rapor: 2\n";
        echo "   - Rapor: 10\n";
    }
}
