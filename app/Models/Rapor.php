<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapor extends Model
{
    use HasFactory;

    protected $table = 'rapor';

    protected $fillable = [
        'siswa_id', 'kelas_id', 'tahun_pelajaran_id', 'semester',
        'template_rapor_id', 'total_kehadiran_hadir', 'total_kehadiran_sakit',
        'total_kehadiran_izin', 'total_kehadiran_alpa', 'total_hari_efektif',
        'catatan_wali_kelas', 'prestasi', 'ekstra_kurikuler', 'status',
        'diterbitkan_oleh', 'diterbitkan_at', 'file_path',
    ];

    protected function casts(): array
    {
        return [
            'ekstra_kurikuler' => 'array',
            'diterbitkan_at' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function tahunPelajaran(): BelongsTo
    {
        return $this->belongsTo(TahunPelajaran::class);
    }

    public function templateRapor(): BelongsTo
    {
        return $this->belongsTo(TemplateRapor::class);
    }
}
