<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekapNilai extends Model
{
    use HasFactory;

    protected $table = 'rekap_nilai';

    protected $fillable = ['siswa_id', 'mata_pelajaran_id', 'kelas_id', 'tahun_pelajaran_id', 'semester', 'nilai_pengetahuan', 'nilai_keterampilan', 'nilai_sikap_spiritual', 'nilai_sikap_sosial', 'nilai_akhir', 'predikat', 'deskripsi', 'tuntas'];

    protected function casts(): array
    {
        return ['tuntas' => 'boolean'];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function tahunPelajaran(): BelongsTo
    {
        return $this->belongsTo(TahunPelajaran::class);
    }
}
