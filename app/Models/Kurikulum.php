<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kurikulum extends Model
{
    use HasFactory;

    protected $table = 'kurikulum';

    protected $fillable = ['dapodik_id', 'nama', 'kode', 'deskripsi', 'tipe_penilaian', 'tipe_rapor', 'komponen_nilai', 'bobot_nilai', 'is_active'];

    protected function casts(): array
    {
        return [
            'komponen_nilai' => 'array',
            'bobot_nilai' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function templateRapor(): HasMany
    {
        return $this->hasMany(TemplateRapor::class);
    }

    public function mataPelajaran(): HasMany
    {
        return $this->hasMany(MataPelajaran::class);
    }
}
