<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrangTua extends Model
{
    use HasFactory;

    protected $table = 'orang_tua';

    protected $fillable = [
        'siswa_id', 'hubungan', 'nama_lengkap', 'nik', 'tempat_lahir',
        'tanggal_lahir', 'pendidikan', 'pekerjaan', 'penghasilan',
        'telepon', 'email', 'alamat', 'is_wali_utama', 'user_id',
        'dapodik_id',
    ];

    protected function casts(): array
    {
        return ['is_wali_utama' => 'boolean', 'tanggal_lahir' => 'date'];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
