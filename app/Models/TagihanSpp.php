<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TagihanSpp extends Model
{
    use HasFactory;

    protected $table = 'tagihan_spp';

    protected $fillable = ['siswa_id', 'tahun_pelajaran_id', 'bulan', 'tahun', 'tarif_spp_id', 'nominal_tagihan', 'diskon', 'denda', 'nominal_akhir', 'status', 'tanggal_jatuh_tempo'];

    protected function casts(): array
    {
        return ['tanggal_jatuh_tempo' => 'date'];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function tarifSpp(): BelongsTo
    {
        return $this->belongsTo(TarifSpp::class);
    }

    public function tahunPelajaran(): BelongsTo
    {
        return $this->belongsTo(TahunPelajaran::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(PembayaranSpp::class);
    }
}
