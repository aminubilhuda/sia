<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailGaji extends Model
{
    use HasFactory;

    protected $table = 'detail_gaji';

    protected $fillable = ['gaji_pegawai_id', 'komponen_gaji_id', 'nominal', 'keterangan'];

    public function gajiPegawai(): BelongsTo
    {
        return $this->belongsTo(GajiPegawai::class);
    }

    public function komponenGaji(): BelongsTo
    {
        return $this->belongsTo(KomponenGaji::class);
    }
}
