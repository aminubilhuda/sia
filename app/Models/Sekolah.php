<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    use HasFactory;

    protected $table = 'sekolah';

    protected $fillable = ['npsn', 'nama_sekolah', 'jenjang', 'alamat', 'kota', 'provinsi', 'kode_pos', 'telepon', 'email', 'website', 'logo', 'kepala_sekolah', 'nip_kepala', 'akreditasi', 'dapodik_last_sync'];
}
