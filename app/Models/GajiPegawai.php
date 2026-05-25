<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GajiPegawai extends Model
{
    use HasFactory;

    protected $table = 'gaji_pegawai';

    protected $fillable = ['pegawai_id', 'periode_bulan', 'periode_tahun', 'total_penghasilan', 'total_potongan', 'gaji_bersih', 'status', 'tanggal_bayar', 'metode_bayar', 'slip_path', 'dibuat_oleh'];

    protected function casts(): array
    {
        return ['tanggal_bayar' => 'date'];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function dibuatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailGaji::class);
    }
}
