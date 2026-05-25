<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembayaranSpp extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_spp';

    protected $fillable = ['tagihan_spp_id', 'siswa_id', 'nomor_kwitansi', 'tanggal_bayar', 'nominal_bayar', 'metode_bayar', 'bukti_bayar', 'catatan', 'diterima_oleh'];

    protected function casts(): array
    {
        return ['tanggal_bayar' => 'date'];
    }

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(TagihanSpp::class, 'tagihan_spp_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function diterimaOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterima_oleh');
    }

    public function koreksi(): HasMany
    {
        return $this->hasMany(KoreksiPembayaran::class);
    }
}
