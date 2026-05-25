<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TarifSpp extends Model
{
    use HasFactory;

    protected $table = 'tarif_spp';

    protected $fillable = ['tahun_pelajaran_id', 'tingkat', 'nama_tarif', 'nominal', 'keterangan'];

    public function tahunPelajaran(): BelongsTo
    {
        return $this->belongsTo(TahunPelajaran::class);
    }
}
