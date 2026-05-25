<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsensiPegawai extends Model
{
    use HasFactory;

    protected $table = 'absensi_pegawai';

    protected $fillable = ['pegawai_id', 'tanggal', 'jam_masuk', 'jam_keluar', 'status', 'keterlambatan_menit', 'keterangan', 'sumber', 'dicatat_oleh'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'jam_masuk' => 'datetime', 'jam_keluar' => 'datetime'];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }
}
