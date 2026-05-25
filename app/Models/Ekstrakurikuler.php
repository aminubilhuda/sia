<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ekstrakurikuler extends Model
{
    use HasFactory;

    protected $table = 'ekstrakurikuler';

    protected $fillable = ['nama', 'pembina_id', 'deskripsi', 'hari', 'jam_mulai', 'jam_selesai', 'tempat', 'kuota', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function pembina(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pembina_id');
    }
}
