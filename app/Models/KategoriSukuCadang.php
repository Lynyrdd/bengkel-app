<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriSukuCadang extends Model
{
    protected $table = 'kategori_suku_cadang';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;

    protected $fillable = ['id_induk', 'nama_kategori'];

    // Kategori induk (hierarki)
    public function induk(): BelongsTo
    {
        return $this->belongsTo(self::class, 'id_induk', 'id_kategori');
    }

    // Sub-kategori
    public function anak(): HasMany
    {
        return $this->hasMany(self::class, 'id_induk', 'id_kategori');
    }

    public function sukuCadang(): HasMany
    {
        return $this->hasMany(SukuCadang::class, 'id_kategori', 'id_kategori');
    }
}