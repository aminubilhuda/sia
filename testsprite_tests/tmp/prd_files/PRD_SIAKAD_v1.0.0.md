# PRODUCT REQUIREMENTS DOCUMENT
# Sistem Informasi Akademik (SIAKAD)
### *Integrated School Management System*

---

| Field | Detail |
|---|---|
| **Versi** | 1.0.0 |
| **Tanggal** | Mei 2026 |
| **Status** | Draft — Untuk Review |
| **Tech Stack** | Laravel 13 · MySQL · Blade · Tailwind CSS · API Dapodik |
| **Sasaran** | Sekolah SD / SMP / SMA / SMK / Madrasah |

---

## Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Arsitektur Sistem](#2-arsitektur-sistem)
3. [Desain Database](#3-desain-database)
   - 3.9 [Tabel Audit & Konfigurasi Sistem](#39-tabel-audit--konfigurasi-sistem)
4. [Spesifikasi Modul](#4-spesifikasi-modul)
5. [Sistem Notifikasi](#5-sistem-notifikasi)
6. [Integrasi API Dapodik](#6-integrasi-api-dapodik)
7. [Keamanan & Privasi](#7-keamanan--privasi)
8. [Panduan UI/UX](#8-panduan-uiux)
9. [Persyaratan Non-Fungsional](#9-persyaratan-non-fungsional)
10. [Rencana Implementasi](#10-rencana-implementasi)
11. [Daftar Laporan Sistem](#11-daftar-laporan-sistem)
12. [Analisis Risiko](#12-analisis-risiko)
13. [Penutup](#13-penutup)

---

## 1. PENDAHULUAN

### 1.1 Latar Belakang

Pengelolaan data akademik di sekolah saat ini masih banyak dilakukan secara manual menggunakan buku fisik, spreadsheet, atau sistem yang terfragmentasi. Hal ini menyebabkan ketidakefisienan, potensi kesalahan data, dan keterbatasan akses informasi bagi orang tua siswa.

Sistem Informasi Akademik (SIAKAD) hadir sebagai solusi terintegrasi yang mencakup seluruh aspek operasional sekolah mulai dari manajemen data siswa, absensi, penilaian dan rapor, penggajian (pengajian), pembayaran SPP, hingga portal pemantauan bagi orang tua siswa.

Sistem ini dirancang untuk mendukung berbagai kurikulum yang berlaku di Indonesia, termasuk **Kurikulum 2013 (K-13)** dan **Kurikulum Merdeka**, serta mampu mengakomodasi perubahan kurikulum di masa mendatang. Integrasi dengan **API Dapodik** (Data Pokok Pendidikan) memastikan sinkronisasi data yang akurat dengan sistem nasional Kemdikbudristek.

### 1.2 Tujuan Produk

- Membangun sistem manajemen akademik terpusat yang menghilangkan silo data antar departemen sekolah.
- Menyediakan platform digital yang memudahkan administrasi sekolah dalam mengelola data siswa, guru, dan karyawan.
- Mengotomasi proses penilaian, generate rapor, perhitungan SPP, dan penggajian.
- Memberikan akses real-time kepada orang tua untuk memantau perkembangan akademik, kehadiran, dan keuangan siswa.
- Memastikan kepatuhan terhadap standar Kemdikbudristek melalui integrasi Dapodik.
- Mendukung multi-kurikulum dan **2 tipe rapor** secara bersamaan dalam satu sistem.

### 1.3 Ruang Lingkup

Sistem SIAKAD mencakup **9 modul utama** dengan sub-modul pendukung:

1. Modul Master Data & Konfigurasi Sistem — termasuk **audit trail**, **pengaturan sistem**, dan **manajemen pengguna**
2. Modul Manajemen Tahun Pelajaran & Kurikulum — termasuk **2 tipe rapor**, **kalender akademik**, **jadwal pelajaran**
3. Modul Manajemen Data Siswa — termasuk **data orang tua/wali**, **mutasi**, **ekstrakurikuler**
4. Modul Manajemen Data Guru & Karyawan
5. Modul Absensi (Siswa, Guru, Karyawan) — termasuk **QR Code**, **fingerprint**, **pengajuan cuti**
6. Modul Penilaian & Rapor (2 Tipe) — termasuk **analisis nilai**, **audit perubahan nilai**
7. Modul Pembayaran SPP — termasuk **koreksi/refund**, **diskon**, **denda**
8. Modul Pengajian / Payroll — termasuk **BPJS**, **PPh 21**, **slip gaji PDF**
9. Modul Portal Orang Tua & Notifikasi — termasuk **multi-channel notification** (WA, Email, In-App)

### 1.4 Definisi & Singkatan

| Istilah | Definisi |
|---|---|
| **SIAKAD** | Sistem Informasi Akademik — nama sistem yang dikembangkan |
| **Dapodik** | Data Pokok Pendidikan — sistem data nasional Kemdikbudristek |
| **K-13** | Kurikulum 2013 yang berlaku di Indonesia |
| **Kur. Merdeka** | Kurikulum Merdeka yang berlaku sejak 2022 |
| **CP** | Capaian Pembelajaran — standar penilaian Kurikulum Merdeka |
| **KKM** | Kriteria Ketuntasan Minimal — standar penilaian K-13 |
| **TP** | Tahun Pelajaran (contoh: 2024/2025) |
| **SPP** | Sumbangan Pembinaan Pendidikan — biaya bulanan siswa |
| **NPSN** | Nomor Pokok Sekolah Nasional |
| **NISN** | Nomor Induk Siswa Nasional |
| **NIP** | Nomor Induk Pegawai |
| **Wali Kelas** | Guru penanggung jawab kelas tertentu |
| **P5** | Projek Penguatan Profil Pelajar Pancasila (Kur. Merdeka) |
| **RBAC** | Role-Based Access Control |

---

## 2. ARSITEKTUR SISTEM

### 2.1 Tech Stack

| Layer | Teknologi | Versi | Keterangan |
|---|---|---|---|
| Backend Framework | Laravel | 13.x | PHP framework utama |
| Bahasa Pemrograman | PHP | 8.3+ | Minimum versi 8.2 |
| Database | MySQL | 8.0+ | Primary database |
| Frontend Template | Blade | Laravel Built-in | Server-side rendering |
| CSS Framework | Tailwind CSS | 3.x / 4.x | Utility-first CSS |
| JavaScript | Alpine.js | 3.x | Lightweight JS interactivity |
| Queue | Laravel Queue | Built-in | Background job processing |
| Cache | Redis / File | Configurable | Caching layer |
| Export | Laravel Excel | 3.x | Export ke XLSX/CSV |
| PDF Generator | DomPDF / mPDF / Browsershot | Latest | Generate rapor & slip gaji; Browsershot direkomendasikan untuk layout rapor kompleks |
| Auth | Laravel Sanctum | Built-in | Token-based auth untuk API |
| Storage | Laravel Storage | Built-in | File & foto management |
| Notifikasi | Laravel Notification | Built-in | Email, WhatsApp Gateway |
| Integrasi | Dapodik API | v2.x | Sinkronisasi data nasional |

### 2.2 Arsitektur Aplikasi

Sistem menggunakan arsitektur **MVC (Model-View-Controller)** dengan pola **Repository Pattern** dan **Service Layer** untuk pemisahan logika bisnis yang bersih.

#### 2.2.1 Struktur Direktori Laravel

```
app/
├── Models/               # Eloquent models untuk semua entitas
├── Http/
│   ├── Controllers/      # Controller per modul
│   ├── Middleware/       # Auth, Role, Throttle, Audit
│   └── Requests/         # Form validation requests
├── Services/             # Business logic layer per modul
├── Repositories/         # Data access layer
├── Jobs/                 # Background jobs (import Dapodik, kirim notifikasi, generate rapor)
├── Notifications/        # Notifikasi email & WhatsApp
├── Exports/              # Class export Excel
├── Imports/              # Class import data
└── Observers/            # Eloquent observers untuk audit log otomatis

database/
├── migrations/           # Database schema
└── seeders/              # Data awal & dummy

resources/
├── views/                # Blade templates
│   ├── layouts/
│   ├── components/
│   └── [modul]/
└── css/                  # Tailwind CSS

routes/
├── web.php               # Route web (Blade)
└── api.php               # Route API (Dapodik sync, mobile, portal)
```

### 2.3 Multi-Tenancy

Sistem mendukung mode **Single Sekolah** (default) dan dapat dikembangkan ke mode **Multi-Sekolah/Yayasan** menggunakan pendekatan `sekolah_id` pada setiap tabel. Konfigurasi dipilih saat instalasi.

### 2.4 Role & Hak Akses (RBAC)

| Role | Deskripsi | Akses Utama |
|---|---|---|
| **Super Admin** | Developer / Teknisi sistem | Full akses semua modul + konfigurasi sistem |
| **Admin Sekolah** | Tata usaha / staf administrasi | Manajemen data, absensi, SPP, rapor, laporan |
| **Kepala Sekolah** | Pimpinan sekolah | Dashboard eksekutif, lihat semua laporan, approval |
| **Wakasek Kurikulum** | Wakil kurikulum | Manajemen kurikulum, jadwal, nilai, rapor |
| **Wakasek Kesiswaan** | Wakil kesiswaan | Data siswa, absensi, pelanggaran |
| **Bendahara** | Pengelola keuangan | SPP, pengajian, laporan keuangan |
| **Guru** | Pengajar | Input nilai, absensi kelas diampu, jadwal |
| **Wali Kelas** | Guru wali kelas | Semua hak guru + kelola kelas, cetak rapor |
| **Guru BK** | Bimbingan konseling | Data siswa, catatan konseling, laporan |
| **Karyawan** | Staf non-guru | Lihat slip gaji, absensi pribadi |
| **Orang Tua** | Wali/orang tua siswa | Portal: nilai, absensi, SPP anak |
| **Siswa** | Peserta didik (opsional) | Lihat nilai pribadi, jadwal, pengumuman |

---

## 3. DESAIN DATABASE

### 3.1 Prinsip Desain

- Normalisasi hingga **3NF** dengan indexing untuk performa
- Semua tabel utama menggunakan **soft delete** (`deleted_at`)
- Setiap tabel memiliki `created_at` dan `updated_at`
- Foreign key constraint aktif untuk integritas data
- Kolom `dapodik_id` untuk mapping ke entitas Dapodik
- **Audit trail** pada semua perubahan data sensitif (nilai, SPP, gaji, data siswa) via tabel `audit_logs` yang immutable
- **Konfigurasi sistem** dipisahkan ke tabel `settings` agar dapat diubah via UI tanpa deploy ulang
- Tabel `users` sebagai pusat autentikasi, terhubung ke `siswa`, `pegawai`, dan `orang_tua` via `user_id`

### 3.2 Tabel Master

#### `sekolah`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| npsn | VARCHAR(8) UNIQUE | Nomor Pokok Sekolah Nasional |
| nama_sekolah | VARCHAR(255) | Nama resmi sekolah |
| jenjang | ENUM(SD,SMP,SMA,SMK,MI,MTs,MA) | Jenjang pendidikan |
| alamat | TEXT | Alamat lengkap |
| kota | VARCHAR(100) | Kota/kabupaten |
| provinsi | VARCHAR(100) | Provinsi |
| kode_pos | VARCHAR(10) | Kode pos |
| telepon | VARCHAR(20) | Nomor telepon |
| email | VARCHAR(255) | Email sekolah |
| website | VARCHAR(255) | Website sekolah |
| logo | VARCHAR(255) | Path logo sekolah |
| kepala_sekolah | VARCHAR(255) | Nama kepala sekolah |
| nip_kepala | VARCHAR(30) | NIP kepala sekolah |
| akreditasi | ENUM(A,B,C,Belum) | Status akreditasi |
| dapodik_last_sync | TIMESTAMP NULL | Terakhir sinkron Dapodik |

#### `tahun_pelajaran`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| nama | VARCHAR(20) | Contoh: 2024/2025 |
| tanggal_mulai | DATE | Awal tahun pelajaran |
| tanggal_selesai | DATE | Akhir tahun pelajaran |
| is_aktif | BOOLEAN DEFAULT 0 | Hanya 1 yang aktif pada satu waktu |
| semester_aktif | ENUM(1,2) | Semester yang sedang berjalan |

> **Business Rule:** Hanya 1 tahun pelajaran yang boleh `is_aktif = true` setiap saat. Perubahan harus melalui proses konfirmasi.

#### `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| name | VARCHAR(255) | Nama lengkap pengguna |
| email | VARCHAR(255) UNIQUE | Email login |
| password | VARCHAR(255) | Hash bcrypt |
| role | ENUM(super_admin,admin_sekolah,kepala_sekolah,wakasek_kurikulum,wakasek_kesiswaan,bendahara,guru,wali_kelas,guru_bk,karyawan,orang_tua,siswa) | Role pengguna (RBAC via Spatie) |
| foto | VARCHAR(255) NULL | Path foto profil |
| is_active | BOOLEAN DEFAULT 1 | Status aktif akun |
| two_factor_secret | TEXT NULL | Secret key 2FA |
| two_factor_recovery_codes | TEXT NULL | Kode recovery 2FA |
| last_login_at | TIMESTAMP NULL | Waktu login terakhir |
| email_verified_at | TIMESTAMP NULL | Verifikasi email |
| remember_token | VARCHAR(100) NULL | Laravel remember token |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diubah |
| deleted_at | TIMESTAMP NULL | Soft delete |

> **Catatan:** Role di atas setara dengan definisi di tabel `roles` Spatie Laravel Permission. Relasi many-to-many via `model_has_roles`.

#### `settings`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| key | VARCHAR(100) UNIQUE | Kunci pengaturan (contoh: `warna_primer`, `batas_alpa`, `denda_per_hari`) |
| value | TEXT | Nilai pengaturan (disimpan sebagai string/json) |
| grup | VARCHAR(50) | Kelompok pengaturan (umum, spp, absensi, rapor, notifikasi) |
| keterangan | TEXT NULL | Penjelasan fungsi pengaturan |
| is_active | BOOLEAN DEFAULT 1 | Status aktif |

> **Catatan:** Tabel ini menggantikan file `config/siakad.php` untuk pengaturan yang perlu diubah via UI tanpa deploy ulang. Contoh: warna tema sekolah, threshold notifikasi, denda keterlambatan SPP.

#### `kurikulum`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| nama | VARCHAR(100) | Contoh: Kurikulum 2013, Kurikulum Merdeka |
| kode | VARCHAR(20) | Contoh: K13, KURMER |
| deskripsi | TEXT NULL | Deskripsi kurikulum |
| tipe_penilaian | ENUM(KKM, CP) | Jenis penilaian yang digunakan |
| tipe_rapor | ENUM(A, B) | Tipe template rapor yang digunakan |
| komponen_nilai | JSON | Array komponen nilai (UH, UTS, UAS, dll) |
| bobot_nilai | JSON | Bobot masing-masing komponen (%) — total harus 100 |
| is_active | BOOLEAN DEFAULT 1 | Status kurikulum |

> **Contoh `komponen_nilai`:** `["UH1","UH2","UH3","UTS","UAS","Tugas"]`  
> **Contoh `bobot_nilai`:** `{"UH":20,"UTS":20,"UAS":30,"Tugas":30}`

#### `template_rapor`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| kurikulum_id | BIGINT FK | Relasi ke kurikulum |
| tipe | ENUM(A, B) | Tipe A atau Tipe B |
| nama | VARCHAR(100) | Nama template |
| jenjang | ENUM(SD,SMP,SMA,SMK,...) | Jenjang yang menggunakan template ini |
| template_path | VARCHAR(255) | Path file template Blade/PDF |
| konfigurasi | JSON | Pengaturan tampilan rapor |
| is_active | BOOLEAN DEFAULT 1 | Status aktif template |

> **2 Tipe Rapor:**
> - **Tipe A** — Format K-13: nilai angka + predikat + deskripsi sikap (spiritual & sosial)
> - **Tipe B** — Format Kurikulum Merdeka: Capaian Pembelajaran + narasi + P5

#### `kelas`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| kurikulum_id | BIGINT FK | Kurikulum yang digunakan kelas ini |
| nama_kelas | VARCHAR(20) | Contoh: 7A, 8B, 10 IPA 1 |
| tingkat | TINYINT | Angka tingkat: 7, 8, 9 / 10, 11, 12 |
| jurusan | VARCHAR(100) NULL | Untuk SMA/SMK: IPA, IPS, Teknik, dll |
| wali_kelas_id | BIGINT FK NULL | Relasi ke pegawai (wali kelas) |
| kapasitas | TINYINT DEFAULT 32 | Kapasitas maksimal siswa |
| ruangan | VARCHAR(50) NULL | Nama/kode ruangan kelas |

> **Catatan Penting:** Dalam 1 tahun pelajaran, kelas yang berbeda **dapat menggunakan kurikulum yang berbeda** (mendukung masa transisi, contoh: Kelas 7 & 8 = Kur. Merdeka, Kelas 9 = K-13).

---

### 3.3 Tabel Siswa & Orang Tua

#### `siswa`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| nisn | VARCHAR(10) UNIQUE NULL | Nomor Induk Siswa Nasional |
| nis | VARCHAR(20) UNIQUE | Nomor Induk Siswa (internal sekolah) |
| nama_lengkap | VARCHAR(255) | Nama lengkap siswa |
| nama_panggilan | VARCHAR(100) NULL | Nama panggilan |
| jenis_kelamin | ENUM(L, P) | Laki-laki / Perempuan |
| tempat_lahir | VARCHAR(100) | Kota tempat lahir |
| tanggal_lahir | DATE | Tanggal lahir |
| agama | ENUM(Islam,Kristen,Katolik,Hindu,Buddha,Konghucu) | Agama |
| alamat | TEXT | Alamat lengkap |
| rt_rw | VARCHAR(10) NULL | RT/RW |
| kelurahan | VARCHAR(100) NULL | Kelurahan/desa |
| kecamatan | VARCHAR(100) NULL | Kecamatan |
| kota | VARCHAR(100) NULL | Kota/kabupaten |
| provinsi | VARCHAR(100) NULL | Provinsi |
| kode_pos | VARCHAR(10) NULL | Kode pos |
| telepon | VARCHAR(20) NULL | Nomor telepon siswa |
| email | VARCHAR(255) NULL | Email siswa |
| foto | VARCHAR(255) NULL | Path foto siswa |
| anak_ke | TINYINT NULL | Anak ke berapa |
| jumlah_saudara | TINYINT NULL | Jumlah saudara kandung |
| tinggi_badan | DECIMAL(5,1) NULL | Tinggi badan (cm) |
| berat_badan | DECIMAL(5,1) NULL | Berat badan (kg) |
| golongan_darah | ENUM(A,B,AB,O,Tidak Tahu) NULL | Golongan darah |
| kebutuhan_khusus | VARCHAR(255) NULL | ABK / kebutuhan khusus |
| asal_sekolah | VARCHAR(255) NULL | Sekolah asal (untuk siswa baru/pindahan) |
| tanggal_masuk | DATE | Tanggal masuk/daftar |
| status | ENUM(Aktif,Alumni,Keluar,Pindah,Meninggal) | Status siswa |
| dapodik_id | VARCHAR(50) NULL | ID entitas di Dapodik |
| user_id | BIGINT FK NULL | Relasi ke tabel users (akun login) |
| deleted_at | TIMESTAMP NULL | Soft delete |

#### `orang_tua`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| siswa_id | BIGINT FK | Relasi ke siswa |
| hubungan | ENUM(Ayah,Ibu,Wali) | Hubungan dengan siswa |
| nama_lengkap | VARCHAR(255) | Nama orang tua/wali |
| nik | VARCHAR(16) NULL | NIK orang tua |
| tempat_lahir | VARCHAR(100) NULL | Tempat lahir |
| tanggal_lahir | DATE NULL | Tanggal lahir |
| pendidikan | ENUM(SD,SMP,SMA,D1,D2,D3,S1,S2,S3,Lainnya) NULL | Pendidikan terakhir |
| pekerjaan | VARCHAR(100) NULL | Pekerjaan |
| penghasilan | ENUM(<1jt,1-3jt,3-5jt,5-10jt,>10jt) NULL | Kisaran penghasilan |
| telepon | VARCHAR(20) NULL | Nomor telepon/WA |
| email | VARCHAR(255) NULL | Email |
| alamat | TEXT NULL | Alamat (jika beda dengan siswa) |
| is_wali_utama | BOOLEAN DEFAULT 0 | Apakah kontak utama notifikasi |
| user_id | BIGINT FK NULL | Relasi ke users (akun portal orang tua) |

#### `siswa_kelas` *(pivot)*
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| siswa_id | BIGINT FK | Relasi ke siswa |
| kelas_id | BIGINT FK | Relasi ke kelas |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| semester | ENUM(1, 2) | Semester |
| nomor_absen | TINYINT NULL | Nomor urut absen di kelas |
| status | ENUM(Aktif,Naik,Tinggal,Pindah,Keluar) | Status siswa di kelas ini |
| tanggal_masuk_kelas | DATE | Tanggal mulai di kelas ini |

---

### 3.4 Tabel Pegawai

#### `pegawai`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| nip | VARCHAR(30) UNIQUE NULL | Nomor Induk Pegawai (ASN) |
| nuptk | VARCHAR(16) UNIQUE NULL | Nomor Unik Pendidik & Tenaga Kependidikan |
| nik | VARCHAR(16) UNIQUE NULL | NIK KTP |
| nama_lengkap | VARCHAR(255) | Nama lengkap pegawai |
| jenis_kelamin | ENUM(L, P) | Jenis kelamin |
| tempat_lahir | VARCHAR(100) | Tempat lahir |
| tanggal_lahir | DATE | Tanggal lahir |
| agama | ENUM(Islam,Kristen,Katolik,Hindu,Buddha,Konghucu) | Agama |
| alamat | TEXT | Alamat lengkap |
| telepon | VARCHAR(20) NULL | Nomor telepon/WA |
| email | VARCHAR(255) NULL | Email pegawai |
| foto | VARCHAR(255) NULL | Path foto |
| jenis_pegawai | ENUM(Guru,Tenaga Kependidikan,Guru & TK) | Jenis pegawai |
| status_kepegawaian | ENUM(PNS,PPPK,GTY,GTT,PTY,PTT,Honorer) | Status kepegawaian |
| golongan | VARCHAR(10) NULL | Golongan (untuk PNS/PPPK) |
| jabatan | VARCHAR(100) NULL | Jabatan struktural |
| pendidikan_terakhir | ENUM(D3,S1,S2,S3) | Pendidikan terakhir |
| jurusan_pendidikan | VARCHAR(100) NULL | Jurusan pendidikan |
| tanggal_bergabung | DATE | Tanggal mulai bekerja |
| status | ENUM(Aktif,Cuti,Pensiun,Resign,Meninggal) | Status pegawai |
| nomor_rekening | VARCHAR(50) NULL | No. rekening gaji (terenkripsi) |
| nama_bank | VARCHAR(100) NULL | Nama bank |
| npwp | VARCHAR(20) NULL | NPWP (terenkripsi) |
| dapodik_id | VARCHAR(50) NULL | ID entitas di Dapodik |
| user_id | BIGINT FK NULL | Relasi ke users (akun login) |
| deleted_at | TIMESTAMP NULL | Soft delete |

#### `mata_pelajaran`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| kurikulum_id | BIGINT FK | Relasi ke kurikulum |
| kode | VARCHAR(20) | Kode mata pelajaran |
| nama | VARCHAR(255) | Nama mata pelajaran |
| kelompok | ENUM(A,B,C,Muatan Lokal,Ekstra) | Kelompok mapel dalam kurikulum |
| tingkat | TINYINT | Tingkat kelas (7, 8, 9, 10, 11, 12) |
| jurusan | VARCHAR(100) NULL | Khusus jurusan tertentu (jika ada) |
| jam_per_minggu | TINYINT DEFAULT 2 | Alokasi jam per minggu |
| kkm | TINYINT NULL | KKM untuk K-13 (0–100) |
| capaian_pembelajaran | TEXT NULL | Teks CP untuk Kur. Merdeka |
| is_active | BOOLEAN DEFAULT 1 | Status aktif |

#### `mengajar` *(pivot guru–mapel–kelas)*
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| pegawai_id | BIGINT FK | Relasi ke pegawai (guru) |
| mata_pelajaran_id | BIGINT FK | Relasi ke mata pelajaran |
| kelas_id | BIGINT FK | Relasi ke kelas |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| semester | ENUM(1, 2) | Semester |

#### `jadwal_pelajaran`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| kelas_id | BIGINT FK | Relasi ke kelas |
| mata_pelajaran_id | BIGINT FK | Relasi ke mata pelajaran |
| pegawai_id | BIGINT FK | Relasi ke pegawai (guru pengampu) |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| semester | ENUM(1, 2) | Semester |
| hari | ENUM(Senin,Selasa,Rabu,Kamis,Jumat,Sabtu) | Hari pelaksanaan |
| jam_ke_mulai | TINYINT | Jam pelajaran ke- (mulai) |
| jam_ke_selesai | TINYINT | Jam pelajaran ke- (selesai) |
| ruangan | VARCHAR(50) NULL | Ruangan kelas/lab |

---

### 3.5 Tabel Absensi

#### `absensi_siswa`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| siswa_id | BIGINT FK | Relasi ke siswa |
| kelas_id | BIGINT FK | Relasi ke kelas |
| mata_pelajaran_id | BIGINT FK NULL | NULL = absensi harian; FK = absensi per mapel |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| tanggal | DATE | Tanggal absensi |
| jam_ke | TINYINT NULL | Jam pelajaran ke- (jika per mapel) |
| status | ENUM(Hadir,Sakit,Izin,Alpa,Terlambat,Dispensasi) | Status kehadiran |
| keterangan | TEXT NULL | Keterangan tambahan |
| surat_keterangan | VARCHAR(255) NULL | Path file surat (jika ada) |
| dicatat_oleh | BIGINT FK | User yang mencatat |

#### `absensi_pegawai`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| pegawai_id | BIGINT FK | Relasi ke pegawai |
| tanggal | DATE | Tanggal absensi |
| jam_masuk | TIME NULL | Jam masuk |
| jam_keluar | TIME NULL | Jam keluar |
| status | ENUM(Hadir,Sakit,Izin,Alpa,Cuti,Dinas Luar,Terlambat) | Status kehadiran |
| keterlambatan_menit | SMALLINT DEFAULT 0 | Menit keterlambatan |
| keterangan | TEXT NULL | Keterangan |
| sumber | ENUM(Manual,Fingerprint,QR) | Sumber data absensi |
| dicatat_oleh | BIGINT FK NULL | User yang mencatat (jika manual) |

---

### 3.6 Tabel Penilaian & Rapor

#### `nilai`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| siswa_id | BIGINT FK | Relasi ke siswa |
| mata_pelajaran_id | BIGINT FK | Relasi ke mata pelajaran |
| kelas_id | BIGINT FK | Relasi ke kelas |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| semester | ENUM(1, 2) | Semester |
| komponen | VARCHAR(50) | Contoh: UH1, UH2, UTS, UAS, Tugas1 |
| nilai | DECIMAL(5,2) | Nilai (0.00–100.00) |
| bobot | DECIMAL(5,2) NULL | Bobot komponen (%) |
| keterangan | TEXT NULL | Keterangan nilai |
| input_oleh | BIGINT FK | Guru yang menginput |

#### `rekap_nilai` *(nilai akhir per semester)*
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| siswa_id | BIGINT FK | Relasi ke siswa |
| mata_pelajaran_id | BIGINT FK | Relasi ke mata pelajaran |
| kelas_id | BIGINT FK | Relasi ke kelas |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| semester | ENUM(1, 2) | Semester |
| nilai_pengetahuan | DECIMAL(5,2) NULL | Nilai pengetahuan (K-13) |
| nilai_keterampilan | DECIMAL(5,2) NULL | Nilai keterampilan (K-13) |
| nilai_sikap_spiritual | ENUM(A,B,C,D) NULL | Sikap spiritual (K-13) |
| nilai_sikap_sosial | ENUM(A,B,C,D) NULL | Sikap sosial (K-13) |
| nilai_akhir | DECIMAL(5,2) | Nilai akhir gabungan |
| predikat | VARCHAR(20) NULL | A/B/C/D atau Sangat Baik/Baik/Cukup/Perlu Bimbingan |
| deskripsi | TEXT NULL | Deskripsi capaian (Kur. Merdeka) |
| tuntas | BOOLEAN DEFAULT 0 | Apakah mencapai KKM/CP |

#### `rapor`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| siswa_id | BIGINT FK | Relasi ke siswa |
| kelas_id | BIGINT FK | Relasi ke kelas |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| semester | ENUM(1, 2) | Semester |
| template_rapor_id | BIGINT FK | Template rapor yang digunakan (Tipe A/B) |
| total_kehadiran_hadir | SMALLINT DEFAULT 0 | Jumlah hari hadir |
| total_kehadiran_sakit | SMALLINT DEFAULT 0 | Jumlah hari sakit |
| total_kehadiran_izin | SMALLINT DEFAULT 0 | Jumlah hari izin |
| total_kehadiran_alpa | SMALLINT DEFAULT 0 | Jumlah hari alpa |
| total_hari_efektif | SMALLINT DEFAULT 0 | Total hari efektif sekolah |
| catatan_wali_kelas | TEXT NULL | Catatan dari wali kelas |
| prestasi | TEXT NULL | Prestasi/penghargaan |
| ekstra_kurikuler | JSON NULL | Daftar ekskul & nilainya |
| status | ENUM(Draft,Final,Terbit) | Status rapor |
| diterbitkan_oleh | BIGINT FK NULL | User yang menerbitkan |
| diterbitkan_at | TIMESTAMP NULL | Waktu diterbitkan |
| file_path | VARCHAR(255) NULL | Path file PDF rapor |

#### `ekstrakurikuler`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| nama | VARCHAR(100) | Nama kegiatan ekstrakurikuler |
| pembina_id | BIGINT FK | Relasi ke pegawai (pembina) |
| deskripsi | TEXT NULL | Deskripsi kegiatan |
| hari | VARCHAR(20) NULL | Hari pelaksanaan |
| jam_mulai | TIME NULL | Waktu mulai |
| jam_selesai | TIME NULL | Waktu selesai |
| tempat | VARCHAR(100) NULL | Tempat kegiatan |
| kuota | TINYINT DEFAULT 30 | Kuota maksimal peserta |
| is_active | BOOLEAN DEFAULT 1 | Status aktif |

#### `siswa_ekskul` *(pivot siswa–ekstrakurikuler)*
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| siswa_id | BIGINT FK | Relasi ke siswa |
| ekstrakurikuler_id | BIGINT FK | Relasi ke ekstrakurikuler |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| semester | ENUM(1, 2) | Semester |
| nilai | VARCHAR(50) NULL | Predikat/nilai (Sangat Baik, Baik, Cukup) |
| deskripsi | TEXT NULL | Deskripsi perkembangan |

---

### 3.7 Tabel SPP & Keuangan

#### `tarif_spp`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| tingkat | TINYINT | Tingkat kelas |
| nama_tarif | VARCHAR(100) | Nama tarif (Reguler, Beasiswa, dll) |
| nominal | DECIMAL(12,2) | Nominal SPP per bulan |
| keterangan | TEXT NULL | Keterangan tarif |

#### `tagihan_spp`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| siswa_id | BIGINT FK | Relasi ke siswa |
| tahun_pelajaran_id | BIGINT FK | Relasi ke tahun pelajaran |
| bulan | TINYINT | Bulan tagihan (1–12) |
| tahun | SMALLINT | Tahun tagihan |
| tarif_spp_id | BIGINT FK | Relasi ke tarif SPP |
| nominal_tagihan | DECIMAL(12,2) | Nominal yang harus dibayar |
| diskon | DECIMAL(12,2) DEFAULT 0 | Diskon/beasiswa |
| denda | DECIMAL(12,2) DEFAULT 0 | Denda keterlambatan |
| nominal_akhir | DECIMAL(12,2) | Total yang harus dibayar |
| status | ENUM(Belum Bayar,Sebagian,Lunas) | Status pembayaran |
| tanggal_jatuh_tempo | DATE | Batas tanggal pembayaran |

#### `pembayaran_spp`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| tagihan_spp_id | BIGINT FK | Relasi ke tagihan SPP |
| siswa_id | BIGINT FK | Relasi ke siswa (denormalisasi) |
| nomor_kwitansi | VARCHAR(50) UNIQUE | Nomor kwitansi otomatis (format: SPP-YYYY-XXXXX) |
| tanggal_bayar | DATE | Tanggal pembayaran |
| nominal_bayar | DECIMAL(12,2) | Jumlah yang dibayarkan |
| metode_bayar | ENUM(Tunai,Transfer,QRIS,VA) | Metode pembayaran |
| bukti_bayar | VARCHAR(255) NULL | Path foto bukti transfer |
| catatan | TEXT NULL | Catatan pembayaran |
| diterima_oleh | BIGINT FK | User penerima pembayaran |

#### `koreksi_pembayaran`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| pembayaran_spp_id | BIGINT FK | Relasi ke pembayaran SPP |
| nominal_sebelum | DECIMAL(12,2) | Nominal sebelum koreksi |
| nominal_sesudah | DECIMAL(12,2) | Nominal setelah koreksi |
| alasan | TEXT | Alasan koreksi/refund |
| dibuat_oleh | BIGINT FK | User yang melakukan koreksi |
| created_at | TIMESTAMP | Waktu koreksi |

---

### 3.8 Tabel Pengajian / Payroll

#### `komponen_gaji`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| nama | VARCHAR(100) | Nama komponen |
| tipe | ENUM(Penghasilan, Potongan) | Jenis komponen |
| kategori | VARCHAR(50) | Tetap, Variabel, Pajak, BPJS |
| formula | VARCHAR(255) NULL | Formula perhitungan (jika variabel) |
| is_active | BOOLEAN DEFAULT 1 | Status aktif |

**Contoh komponen:**

| Penghasilan | Potongan |
|---|---|
| Gaji Pokok | PPh 21 |
| Tunjangan Fungsional | BPJS Kesehatan (1%) |
| Tunjangan Kehadiran | BPJS Ketenagakerjaan (2%) |
| Tunjangan Jabatan | Potongan Ketidakhadiran |
| Uang Makan | Pinjaman Koperasi |
| Tunjangan Transport | |

#### `gaji_pegawai`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| pegawai_id | BIGINT FK | Relasi ke pegawai |
| periode_bulan | TINYINT | Bulan (1–12) |
| periode_tahun | SMALLINT | Tahun |
| total_penghasilan | DECIMAL(12,2) | Total penghasilan kotor |
| total_potongan | DECIMAL(12,2) | Total potongan |
| gaji_bersih | DECIMAL(12,2) | Gaji bersih (take home pay) |
| status | ENUM(Draft,Diproses,Dibayar) | Status pembayaran gaji |
| tanggal_bayar | DATE NULL | Tanggal gaji dibayarkan |
| metode_bayar | ENUM(Transfer,Tunai) NULL | Metode pembayaran |
| slip_path | VARCHAR(255) NULL | Path file PDF slip gaji |
| dibuat_oleh | BIGINT FK | User yang memproses |

#### `detail_gaji`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| gaji_pegawai_id | BIGINT FK | Relasi ke gaji pegawai |
| komponen_gaji_id | BIGINT FK | Relasi ke komponen gaji |
| nominal | DECIMAL(12,2) | Nominal komponen ini |
| keterangan | TEXT NULL | Keterangan detail |

---

### 3.9 Tabel Audit & Konfigurasi Sistem

#### `audit_logs`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT PK AI | Primary key |
| user_id | BIGINT FK NULL | Pelaku aksi (nullable untuk sistem/cron) |
| tipe | ENUM(nilai,spp,gaji,siswa,pegawai,absensi,pengguna,sistem) | Kategori entitas yang diubah |
| aksi | ENUM(create,update,delete,restore,login,export,import) | Jenis aksi |
| tabel | VARCHAR(100) | Nama tabel yang diubah |
| target_id | BIGINT NULL | ID record yang diubah |
| data_lama | JSON NULL | Data sebelum perubahan |
| data_baru | JSON NULL | Data setelah perubahan |
| ip_address | VARCHAR(45) NULL | IP address pelaku |
| user_agent | TEXT NULL | User agent browser |
| created_at | TIMESTAMP | Waktu aksi (immutable — tidak boleh diubah) |

> **Business Rule:** `audit_logs` bersifat **immutable** — hanya insert, tidak boleh update/delete. Wajib untuk compliance dan tracing perubahan data sensitif (nilai, SPP, gaji).

---

## 4. SPESIFIKASI MODUL

### 4.1 Modul Manajemen Tahun Pelajaran & Kurikulum

**Fitur:**
- CRUD Tahun Pelajaran dengan validasi hanya 1 yang aktif
- Set semester aktif (1 atau 2) per tahun pelajaran
- CRUD Kurikulum dengan konfigurasi komponen nilai dan bobot via JSON
- Manajemen 2 tipe template rapor (Tipe A dan Tipe B)
- Proses **Naik Kelas**: otomatis promosi siswa ke tingkat berikutnya
- Konfigurasi kalender akademik (hari libur, tanggal penting)
- **Manajemen Jadwal Pelajaran**: CRUD jadwal per kelas, deteksi bentrok ruang/guru, cetak jadwal

**Business Rules:**
- Hanya 1 tahun pelajaran yang boleh aktif setiap saat
- Total bobot komponen nilai dalam 1 kurikulum harus = 100%
- 1 kelas dapat menggunakan kurikulum berbeda (mendukung masa transisi)
- Template Tipe A dan Tipe B masing-masing dapat dikustomisasi per jenjang
- Jadwal pelajaran tidak boleh bentrok (guru, ruangan, jam) dalam 1 hari yang sama

---

### 4.2 Modul Manajemen Data Siswa

**Fitur:**
- CRUD data lengkap siswa (37 field biodata)
- Upload & manajemen foto siswa
- Pencarian dan filter multi-kriteria (kelas, status, angkatan, dll)
- Import data siswa dari Excel (template tersedia untuk diunduh)
- Export data siswa ke Excel / PDF
- Mutasi siswa (pindah kelas, pindah sekolah, keluar)
- Riwayat kelas siswa (histori per tahun pelajaran)
- Manajemen data orang tua/wali (ayah, ibu, wali — bisa lebih dari 1)
- Cetak kartu siswa
- Sinkronisasi data dari API Dapodik (per NISN)

**Integrasi Dapodik:**
- Fetch data siswa berdasarkan NISN dari Dapodik API
- Sinkronisasi berkala (cron job harian otomatis)
- Highlight data yang berbeda antara SIAKAD dan Dapodik (conflict resolution)
- Log sinkronisasi lengkap dengan timestamp dan status

**Manajemen Ekstrakurikuler (sub-modul Siswa):**
- CRUD kegiatan ekstrakurikuler (nama, pembina, jadwal, kuota)
- Pendaftaran/pemilihan ekskul oleh siswa (dengan batas kuota)
- Input nilai/predikat ekskul per semester (Sangat Baik, Baik, Cukup)
- Ekskul tercantum otomatis di rapor siswa
- Laporan peserta ekskul per kegiatan

---

### 4.3 Modul Absensi

#### 4.3.1 Absensi Siswa
- Input absensi harian per kelas oleh wali kelas
- Input absensi per mata pelajaran oleh guru pengampu
- QR Code absensi (siswa scan QR di kelas)
- Rekap absensi otomatis per bulan, semester, tahun pelajaran
- Alert otomatis ke orang tua jika siswa alpa 3x berturut-turut
- Laporan absensi: per kelas, per siswa, per mata pelajaran
- Izin & dispensasi terkelola dengan upload bukti surat (surat dokter, surat orang tua)
- **Workflow izin**: Siswa/Dosen → Wali Kelas approve → otomatis catat di absensi
- Statistik kehadiran per siswa (persentase per bulan/semester)

#### 4.3.2 Absensi Guru & Karyawan
- Input absensi manual oleh admin atau self-service
- Integrasi fingerprint via API (opsional, konfigurabel)
- QR Code check-in/check-out untuk pegawai
- Penghitungan otomatis keterlambatan dan total jam kerja
- Pengajuan cuti dengan approval workflow (Karyawan → Kepala Sekolah)
- Rekap absensi bulanan otomatis untuk perhitungan tunjangan kehadiran

---

### 4.4 Modul Penilaian & Rapor

#### 4.4.1 Input Nilai
- Form input nilai oleh guru pengampu per komponen (UH, UTS, UAS, Tugas)
- Nilai otomatis terkalkulasi berdasarkan bobot kurikulum
- Validasi: nilai tidak boleh melebihi 100, warning jika di bawah KKM
- Import nilai massal dari Excel (template per kelas per mapel)
- Riwayat perubahan nilai dengan audit trail (siapa, kapan, nilai lama, nilai baru)
- Nilai sikap spiritual & sosial (K-13) dengan predikat A/B/C/D
- Narasi deskripsi capaian pembelajaran (Kur. Merdeka)

#### 4.4.2 Generate Rapor — 2 Tipe

| | Rapor Tipe A (K-13) | Rapor Tipe B (Kur. Merdeka) |
|---|---|---|
| **Nilai** | Angka + Predikat A/B/C/D | Angka + Predikat + Deskripsi CP |
| **Sikap** | Spiritual & Sosial (A/B/C/D) | Profil Pelajar Pancasila |
| **P5** | — | Ada, dengan deskripsi tema |
| **KKM** | Ditampilkan per mapel | — |
| **Format** | Standar Kemdikbud K-13 | Standar Kemdikbud Kur. Merdeka |

- Preview rapor sebelum dicetak/diterbitkan
- Cetak massal per kelas (batch) atau per siswa
- Export rapor ke PDF siap cetak
- Rapor digital dapat diakses orang tua via portal
- Histori rapor tersimpan per semester per tahun pelajaran

#### 4.4.3 Analisis Nilai
- Rata-rata kelas per mata pelajaran
- Grafik distribusi nilai (histogram)
- Peringkat siswa per kelas dan per angkatan
- Laporan siswa di bawah KKM/CP untuk tindak lanjut guru/BK
- Perbandingan nilai antar semester

---

### 4.5 Modul Pembayaran SPP

**Fitur:**
- Konfigurasi tarif SPP per tingkat per tahun pelajaran
- Generate tagihan otomatis per bulan untuk semua siswa aktif (via Job Queue)
- Pencatatan pembayaran dengan nomor kwitansi otomatis (`SPP-YYYY-XXXXX`)
- Dukungan metode bayar: Tunai, Transfer Bank, QRIS, Virtual Account
- Upload bukti transfer untuk verifikasi admin
- Pengelolaan diskon & beasiswa (persentase atau nominal)
- Konfigurasi denda keterlambatan (otomatis atau manual)
- **Koreksi/Refund pembayaran** — pembatalan atau perubahan nominal dengan audit trail (alasan, siapa, nominal sebelum/sesudah)
- Laporan tunggakan SPP per kelas / per siswa
- Laporan penerimaan SPP harian, bulanan, tahunan
- Export laporan ke Excel & PDF
- Notifikasi reminder tagihan ke orang tua (WhatsApp/Email) H-3 dan H+3
- Cetak kwitansi pembayaran (PDF)

---

### 4.6 Modul Pengajian / Payroll

**Fitur:**
- Konfigurasi komponen gaji fleksibel (tambah/ubah/hapus komponen)
- Setup gaji pokok dan tunjangan tetap per pegawai
- Perhitungan tunjangan kehadiran otomatis berdasarkan data absensi bulan berjalan
- Perhitungan potongan ketidakhadiran otomatis
- Perhitungan pajak **PPh 21** sesuai ketentuan berlaku
- Perhitungan iuran **BPJS Kesehatan** (4% pemberi kerja + 1% pegawai) dan **BPJS Ketenagakerjaan**
- Generate slip gaji PDF per pegawai
- Proses gaji massal (batch processing) per bulan via Job Queue
- Export semua slip gaji bulan ini dalam 1 ZIP
- Laporan penggajian bulanan dan tahunan
- Riwayat gaji lengkap per pegawai

---

### 4.7 Modul Portal Orang Tua

**Fitur:**
- Login dengan akun terpisah, terhubung ke data siswa
- 1 akun orang tua dapat memantau **multiple anak** (untuk keluarga dengan beberapa anak di sekolah yang sama)
- Dashboard ringkasan: kehadiran hari ini, nilai terbaru, tagihan SPP
- Lihat absensi anak secara real-time (harian & bulanan)
- Lihat nilai dan rekap penilaian per mata pelajaran per semester
- Unduh rapor digital (PDF) per semester
- Lihat tagihan SPP beserta riwayat pembayaran
- Upload bukti pembayaran SPP
- Pengumuman sekolah
- Profil dan biodata anak (read-only, update via admin)
- Notifikasi push/email/WhatsApp untuk:
  - Siswa alpa tidak hadir
  - Tagihan SPP jatuh tempo
  - Rapor baru diterbitkan

---

### 4.8 Modul Integrasi Dapodik

#### Endpoint yang Digunakan

| Endpoint Dapodik | Fungsi | Frekuensi Sync |
|---|---|---|
| `/api/v1/sekolah/{npsn}` | Data profil sekolah | Manual / Mingguan |
| `/api/v1/peserta-didik/{nisn}` | Data siswa per NISN | Harian otomatis |
| `/api/v1/ptk/{nuptk}` | Data guru/PTK per NUPTK | Harian otomatis |
| `/api/v1/rombel` | Data rombongan belajar (kelas) | Manual |
| `/api/v1/jadwal` | Data jadwal pelajaran | Manual |

#### Mekanisme Sinkronisasi

- Sinkronisasi menggunakan **Laravel Job Queue** (async) agar tidak memblokir UI
- Konflik data ditampilkan di dashboard dengan opsi: *Keep Local* / *Use Dapodik*
- Log sinkronisasi tersimpan: timestamp, status, jumlah data updated/inserted/error
- Retry otomatis 3× jika API Dapodik timeout atau error 5xx
- Rate limiting mengikuti ketentuan API Dapodik Kemdikbudristek
- Jika API Dapodik down, sistem SIAKAD tetap berjalan normal (graceful degradation)

#### Konfigurasi `.env`

```env
DAPODIK_BASE_URL=https://api.dapodik.kemdikbud.go.id
DAPODIK_API_KEY=your_api_key_here
DAPODIK_NPSN=12345678
DAPODIK_SYNC_SCHEDULE="0 1 * * *"   # Setiap hari jam 01:00
DAPODIK_TIMEOUT=30                   # Timeout detik
DAPODIK_RETRY=3                      # Jumlah retry
```

---

## 5. SISTEM NOTIFIKASI

### 5.1 Channel Notifikasi

| Channel | Target | Keterangan |
|---|---|---|
| **Email** | Semua user | Notifikasi formal, laporan, akun baru |
| **WhatsApp Gateway** | Orang tua, pegawai | Via WA Business API / third-party gateway |
| **In-App Notification** | Semua user | Notifikasi di dalam aplikasi (bell icon) |
| **Push Notification** | Mobile browser | Untuk orang tua via PWA |

### 5.2 Daftar Notifikasi Otomatis

| Event | Channel | Penerima |
|---|---|---|
| Siswa alpa (tidak hadir tanpa keterangan) | WA + In-App | Orang tua |
| Siswa terlambat | WA | Orang tua |
| Siswa alpa 3× berturut-turut | WA + Email | Orang tua + Wali Kelas |
| Tagihan SPP jatuh tempo H-3 | WA + Email | Orang tua |
| Tagihan SPP belum lunas H+3 | WA + Email | Orang tua |
| Rapor telah diterbitkan | WA + Email + In-App | Orang tua |
| Nilai baru diinput (opsional) | In-App | Orang tua |
| Slip gaji bulan ini tersedia | Email + In-App | Pegawai |
| Pengajuan cuti disetujui/ditolak | Email + In-App | Pegawai |
| Sinkronisasi Dapodik selesai | In-App | Admin |
| Import data berhasil/gagal | In-App + Email | Admin yang trigger |

---

## 6. INTEGRASI API DAPODIK

### 6.1 Data Mapping Dapodik → SIAKAD

| Field Dapodik | Field SIAKAD | Tabel |
|---|---|---|
| `id_pd` (peserta didik) | `dapodik_id` | siswa |
| `nisn` | `nisn` | siswa |
| `nama` | `nama_lengkap` | siswa |
| `jenis_kelamin` | `jenis_kelamin` | siswa |
| `tanggal_lahir` | `tanggal_lahir` | siswa |
| `tempat_lahir` | `tempat_lahir` | siswa |
| `id_ptk` | `dapodik_id` | pegawai |
| `nuptk` | `nuptk` | pegawai |
| `nip_baru` | `nip` | pegawai |
| `nama` (PTK) | `nama_lengkap` | pegawai |
| `status_kepegawaian` | `status_kepegawaian` | pegawai |

### 6.2 Contoh Service Class

```php
// app/Services/DapodikService.php

class DapodikService
{
    public function syncSiswa(string $nisn): SyncResult
    {
        $response = Http::timeout(config('dapodik.timeout'))
            ->withToken(config('dapodik.api_key'))
            ->get(config('dapodik.base_url') . "/peserta-didik/{$nisn}");

        if ($response->failed()) {
            throw new DapodikException("Gagal fetch NISN: {$nisn}");
        }

        return $this->mapAndUpsert($response->json(), 'siswa');
    }
}
```

---

## 7. KEAMANAN & PRIVASI

### 7.1 Autentikasi & Sesi

- Login menggunakan email + password dengan hashing **bcrypt**
- **Throttling login:** maksimal 5 percobaan gagal → lockout 15 menit
- Session timeout: 2 jam (admin), 8 jam (orang tua)
- Opsi **Two-Factor Authentication (2FA)** via email OTP untuk role admin
- Force password change pada login pertama

### 7.2 Otorisasi

- RBAC menggunakan package **Spatie Laravel Permission**
- Middleware cek role di setiap route group
- Policy-based authorization untuk operasi sensitif (hapus data, ubah nilai)
- **Audit log** setiap perubahan data sensitif (nilai, pembayaran, gaji)

### 7.3 Keamanan Data

- HTTPS wajib (enforce via middleware)
- Enkripsi kolom sensitif di database (nomor rekening, NPWP) via Laravel `encrypted` cast
- File upload: validasi tipe MIME, ukuran maksimal, rename otomatis (UUID)
- SQL Injection: dicegah oleh Eloquent ORM & prepared statements
- XSS: Blade auto-escape semua output (`{{ }}`)
- CSRF: Laravel CSRF token di semua form
- Data orang tua hanya dapat diakses oleh akun yang bersangkutan (policy)

### 7.4 Backup & Recovery

- Backup database otomatis harian via **Laravel Backup** package
- Retensi backup: 30 hari di server lokal, 1 tahun di cloud storage (S3/R2)
- Backup file (foto, dokumen) mingguan
- Prosedur disaster recovery terdokumentasi

---

## 8. PANDUAN UI/UX

### 8.1 Design System

- **Framework:** Tailwind CSS dengan konfigurasi tema kustom sekolah
- **Font:** Inter (sans-serif) untuk teks umum
- **Warna primer:** dikonfigurasi per sekolah (tersimpan di database)
- **Komponen:** reusable Blade components (`x-card`, `x-table`, `x-form`, `x-modal`, `x-alert`)
- **Icon:** Heroicons atau Lucide Icons
- **Interaktivitas:** Alpine.js untuk modal, dropdown, toggle (tanpa full SPA)

### 8.2 Responsive Design

- Mobile-first approach — optimal di smartphone (terutama portal orang tua)
- Breakpoints Tailwind: `sm` (640px), `md` (768px), `lg` (1024px), `xl` (1280px)
- Portal orang tua: dioptimalkan untuk mobile → layout card-based
- Dashboard admin: dioptimalkan untuk desktop/tablet → layout sidebar

### 8.3 Dashboard per Role

| Role | Komponen Dashboard |
|---|---|
| **Kepala Sekolah** | Total siswa aktif, Grafik kehadiran mingguan, Rekap SPP bulan ini, Pengumuman |
| **Admin** | Shortcut modul, Alert tugas pending, Aktivitas terkini, Statistik ringkas |
| **Wali Kelas** | Daftar siswa kelas, Absensi hari ini, Nilai belum lengkap, Reminder rapor |
| **Guru** | Jadwal mengajar hari ini, Input nilai pending, Absensi kelas diampu |
| **Bendahara** | Tagihan jatuh tempo, Penerimaan hari ini, Belum digaji, Grafik pendapatan |
| **Orang Tua** | Kehadiran anak hari ini, Tagihan SPP, Nilai terbaru, Pengumuman |

---

## 9. PERSYARATAN NON-FUNGSIONAL

### 9.1 Performa

- Halaman utama (dashboard) load time **< 2 detik** pada koneksi 10 Mbps
- Query database dioptimalkan dengan indexing dan Eloquent eager loading
- Proses generate rapor massal (batch) menggunakan **Queue Job** (async)
- Import Excel diproses secara async via Queue dengan progress bar
- Caching untuk data yang jarang berubah (daftar kelas, mapel, kurikulum) via Redis

### 9.2 Skalabilitas

- Mendukung hingga **5.000 siswa aktif** tanpa degradasi performa signifikan
- Arsitektur memungkinkan horizontal scaling (stateless session via Redis)
- Database dapat dipisah read/write (master-slave MySQL) untuk beban tinggi

### 9.3 Ketersediaan

- Target uptime: **99.5%** (maksimal ~44 jam downtime/tahun)
- Maintenance window: Minggu dini hari, dengan notifikasi 24 jam sebelumnya
- Graceful degradation: jika API Dapodik down, sistem SIAKAD tetap berjalan

### 9.4 Kompatibilitas Browser

| Browser | Versi Minimum | Prioritas |
|---|---|---|
| Google Chrome | 90+ | Tinggi |
| Mozilla Firefox | 88+ | Tinggi |
| Microsoft Edge | 90+ | Menengah |
| Safari iOS | 14+ | Tinggi (orang tua mobile) |
| Chrome Android | 90+ | Tinggi (orang tua mobile) |

---

## 10. RENCANA IMPLEMENTASI

### 10.1 Fase Pengembangan

| Fase | Durasi | Deliverable |
|---|---|---|
| **Fase 0:** Setup & Fondasi | 3 minggu | Setup Laravel 13, migration (termasuk users, settings, audit_logs), RBAC (Spatie), layout Blade + Tailwind, Eloquent Observers untuk audit trail |
| **Fase 1:** Master Data | 3 minggu | Sekolah, tahun pelajaran, kurikulum, kelas, mapel, jadwal pelajaran, user management |
| **Fase 2:** Data Siswa & Pegawai | 3 minggu | CRUD siswa lengkap, orang tua, pegawai, ekstrakurikuler, import Excel, foto |
| **Fase 3:** Absensi | 3 minggu | Absensi siswa & pegawai, laporan, QR Code |
| **Fase 4:** Penilaian & Rapor | 4 minggu | Input nilai, kalkulasi otomatis, 2 tipe rapor, generate PDF |
| **Fase 5:** SPP & Keuangan | 3 minggu | Tarif, tagihan otomatis, pembayaran, laporan keuangan |
| **Fase 6:** Payroll | 3 minggu | Komponen gaji, perhitungan otomatis, slip gaji PDF |
| **Fase 7:** Portal Orang Tua | 2 minggu | Dashboard orang tua, notifikasi, mobile optimization |
| **Fase 8:** Integrasi Dapodik | 2 minggu | API sync, Job Queue, conflict resolution, log monitoring |
| **Fase 9:** Testing & Finalisasi | 3 minggu | Unit test, UAT, bug fix, dokumentasi, deployment |
| **Total** | **28 minggu (~7 bulan)** | Sistem siap produksi |

### 10.2 Server Requirements

| Komponen | Minimum | Rekomendasi |
|---|---|---|
| CPU | 2 vCPU | 4 vCPU |
| RAM | 4 GB | 8 GB |
| Storage | 50 GB SSD | 100 GB SSD |
| OS | Ubuntu 22.04 LTS | Ubuntu 22.04 LTS |
| PHP | 8.2+ | 8.3+ |
| MySQL | 8.0+ | 8.0+ |
| Redis | 6.x+ | 7.x+ |
| Web Server | Nginx / Apache | Nginx |

### 10.3 Environment Setup

```bash
# Install dependencies
composer install
npm install && npm run build

# Environment
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate --seed

# Queue Worker (supervisor recommended)
php artisan queue:work --queue=dapodik,notifications,exports,default

# Storage link
php artisan storage:link

# Scheduler (tambahkan ke crontab)
* * * * * cd /path/to/siakad && php artisan schedule:run >> /dev/null 2>&1
```

---

## 11. DAFTAR LAPORAN SISTEM

| No | Nama Laporan | Modul | Format |
|---|---|---|---|
| 1 | Daftar Siswa per Kelas | Siswa | Excel, PDF |
| 2 | Kartu Siswa | Siswa | PDF |
| 3 | Data Orang Tua Siswa | Siswa | Excel |
| 4 | Rekap Absensi Siswa (Bulanan) | Absensi | Excel, PDF |
| 5 | Rekap Absensi Siswa (Semester) | Absensi | Excel, PDF |
| 6 | Daftar Siswa Sering Alpa | Absensi | Excel, PDF |
| 7 | Rekap Absensi Pegawai (Bulanan) | Absensi | Excel, PDF |
| 8 | Laporan Kehadiran Harian | Absensi | PDF |
| 9 | Daftar Nilai per Kelas | Nilai | Excel, PDF |
| 10 | **Rapor Siswa Tipe A** (K-13) | Rapor | PDF |
| 11 | **Rapor Siswa Tipe B** (Kur. Merdeka) | Rapor | PDF |
| 12 | Rekap Nilai per Mata Pelajaran | Nilai | Excel |
| 13 | Peringkat Siswa per Kelas | Nilai | PDF |
| 14 | Laporan Siswa di Bawah KKM | Nilai | Excel |
| 15 | Tagihan SPP per Siswa | SPP | PDF |
| 16 | Rekap Tagihan SPP per Kelas | SPP | Excel, PDF |
| 17 | Tunggakan SPP | SPP | Excel, PDF |
| 18 | Penerimaan SPP Harian | SPP | Excel, PDF |
| 19 | Penerimaan SPP Bulanan | SPP | Excel, PDF |
| 20 | Kwitansi Pembayaran SPP | SPP | PDF |
| 21 | Slip Gaji Pegawai | Payroll | PDF |
| 22 | Rekap Penggajian Bulanan | Payroll | Excel, PDF |
| 23 | Laporan PPh 21 | Payroll | Excel |
| 24 | Log Sinkronisasi Dapodik | Dapodik | PDF |
| 25 | Dashboard Eksekutif | Umum | Web (PDF opsional) |
| 26 | Jadwal Pelajaran per Kelas | Kurikulum | PDF |
| 27 | Laporan Ekstrakurikuler per Kegiatan | Siswa | Excel, PDF |
| 28 | Audit Trail Perubahan Nilai | Nilai | Excel |
| 29 | Audit Trail Pembayaran SPP | SPP | Excel |
| 30 | Laporan Pengaturan Sistem | Umum | PDF |

---

## 12. ANALISIS RISIKO

| Risiko | Dampak | Probabilitas | Mitigasi |
|---|---|---|---|---|
| API Dapodik tidak tersedia / berubah format | Tinggi | Menengah | Sistem tetap berjalan tanpa Dapodik (graceful degradation); fallback ke input manual; pantau changelog API secara berkala |
| Perubahan aturan kurikulum mendadak | Tinggi | Rendah | Desain kurikulum fleksibel via konfigurasi JSON; update komponen nilai tanpa perlu deploy ulang |
| Kehilangan data akibat hardware failure | Sangat Tinggi | Rendah | Backup otomatis harian ke cloud; prosedur disaster recovery terdokumentasi dan diuji berkala |
| Kebocoran data siswa / orang tua | Sangat Tinggi | Rendah | HTTPS wajib, enkripsi data sensitif (nomor rekening, NPWP), RBAC ketat, audit log immutable, penetration testing sebelum go-live |
| Adopsi sistem lambat oleh guru | Menengah | Tinggi | UI intuitif + onboarding training + dokumentasi user manual + helpdesk / contact person |
| Performa lambat saat banyak user bersamaan | Menengah | Menengah | Queue untuk proses berat, Redis caching, indexing database, load testing sebelum go-live |
| Tidak adanya audit trail menyebabkan sulit melacak perubahan data | Tinggi | Menengah | Tabel `audit_logs` immutable + Eloquent Observers untuk otomatis mencatat perubahan data sensitif (nilai, SPP, gaji) |
| Konfigurasi sistem tersebar di hardcode/config file — perubahan butuh deploy | Menengah | Menengah | Tabel `settings` menyimpan semua konfigurasi yang dapat diubah via UI; fallback ke default config jika key tidak ditemukan |
| Data users tidak terpusat — sulit manage akun lintas entitas (siswa, guru, ortu) | Tinggi | Menengah | Satu tabel `users` pusat dengan relasi polymorphic ke `siswa`, `pegawai`, `orang_tua` via `user_id` |
| Generate PDF rapor layout kompleks tidak akurat (DomPDF terbatas) | Menengah | Menengah | Gunakan Browsershot (Puppeteer) sebagai opsi utama; DomPDF sebagai fallback untuk layout sederhana; preview sebelum cetak |

---

## 13. PENUTUP

Dokumen PRD ini merupakan acuan teknis dan fungsional untuk pengembangan **Sistem Informasi Akademik (SIAKAD)** yang komprehensif. Sistem ini dirancang untuk memenuhi kebutuhan operasional sekolah Indonesia dengan mengakomodasi:

- **Fleksibilitas kurikulum** — mendukung K-13 dan Kurikulum Merdeka secara bersamaan
- **Multi-tipe rapor** — Tipe A (K-13) dan Tipe B (Kurikulum Merdeka)
- **Data per tahun pelajaran** — semua data akademik, absensi, nilai, SPP terikat pada tahun pelajaran aktif
- **Integrasi ekosistem nasional** — sinkronisasi dengan API Dapodik Kemdikbudristek
- **Portal orang tua** — pemantauan real-time perkembangan siswa
- **Audit trail & keamanan** — semua perubahan data sensitif tercatat di `audit_logs` immutable
- **Konfigurasi dinamis** — pengaturan sistem via tabel `settings` tanpa perlu deploy ulang
- **Manajemen pengguna terpusat** — satu tabel `users` untuk seluruh role (siswa, guru, pegawai, orang tua)
- **Ekstrakurikuler & jadwal** — manajemen kegiatan non-akademik dan penjadwalan pelajaran

Pengembangan dilakukan secara bertahap (Fase 0–9) dengan total estimasi **28 minggu (~7 bulan)**. Setiap fase menghasilkan deliverable yang dapat diuji dan didemonstrasikan kepada stakeholder sebelum melanjutkan ke fase berikutnya.

Dokumen ini bersifat **living document** dan akan diperbarui seiring perkembangan kebutuhan, feedback stakeholder, dan perubahan regulasi pendidikan yang berlaku.

---

*— Akhir Dokumen PRD SIAKAD v1.0.0 —*

> **Catatan:** Dokumen ini bersifat rahasia dan hanya untuk keperluan internal pengembangan.
