<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplateRapor extends Model
{
    use HasFactory;

    protected $table = 'template_rapor';

    protected $fillable = ['kurikulum_id', 'tipe', 'nama', 'jenjang', 'template_path', 'konfigurasi', 'is_active'];

    protected function casts(): array
    {
        return ['konfigurasi' => 'array', 'is_active' => 'boolean'];
    }

    public function kurikulum(): BelongsTo
    {
        return $this->belongsTo(Kurikulum::class);
    }
}
