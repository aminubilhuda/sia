<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'siswa';

    protected $fillable = [
        'nisn', 'nis', 'nama_lengkap', 'nama_panggilan', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'rt_rw',
        'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos',
        'telepon', 'email', 'foto', 'anak_ke', 'jumlah_saudara',
        'tinggi_badan', 'berat_badan', 'golongan_darah', 'kebutuhan_khusus',
        'asal_sekolah', 'tanggal_masuk', 'status', 'dapodik_id', 'user_id',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date', 'tanggal_masuk' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orangTua(): HasMany
    {
        return $this->hasMany(OrangTua::class);
    }

    public function siswaKelas(): HasMany
    {
        return $this->hasMany(SiswaKelas::class);
    }

    public function kelas(): HasOneThrough
    {
        return $this->hasOneThrough(
            Kelas::class,
            SiswaKelas::class,
            'siswa_id',
            'id',
            'id',
            'kelas_id',
        )->latest('siswa_kelas.created_at');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(AbsensiSiswa::class);
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }

    public function rekapNilai(): HasMany
    {
        return $this->hasMany(RekapNilai::class);
    }

    public function rapor(): HasMany
    {
        return $this->hasMany(Rapor::class);
    }

    public function tagihanSpp(): HasMany
    {
        return $this->hasMany(TagihanSpp::class);
    }

    public function pembayaranSpp(): HasMany
    {
        return $this->hasMany(PembayaranSpp::class);
    }

    public function siswaEkskul(): HasMany
    {
        return $this->hasMany(SiswaEkskul::class);
    }
}
