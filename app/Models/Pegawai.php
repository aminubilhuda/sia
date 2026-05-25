<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pegawai extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'pegawai';

    protected $fillable = [
        'nip', 'nuptk', 'nik', 'nama_lengkap', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'telepon',
        'email', 'foto', 'jenis_pegawai', 'status_kepegawaian', 'golongan',
        'jabatan', 'pendidikan_terakhir', 'jurusan_pendidikan',
        'tanggal_bergabung', 'status', 'nomor_rekening', 'nama_bank',
        'npwp', 'dapodik_id', 'user_id',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date', 'tanggal_bergabung' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
