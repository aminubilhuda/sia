<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KoreksiPembayaran extends Model
{
    use HasFactory;

    protected $table = 'koreksi_pembayaran';

    const UPDATED_AT = null;

    protected $fillable = ['pembayaran_spp_id', 'nominal_sebelum', 'nominal_sesudah', 'alasan', 'dibuat_oleh'];

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(PembayaranSpp::class, 'pembayaran_spp_id');
    }

    public function dibuatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
