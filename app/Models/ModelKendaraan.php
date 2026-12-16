<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelKendaraan extends Model
{
    protected $table = 'model_kendaraan';
    protected $primaryKey = 'id_model';
    public $timestamps = false;

    protected $fillable = ['id_merek', 'nama_model', 'tahun_produksi'];

    public function merek(): BelongsTo
    {
        return $this->belongsTo(MerekKendaraan::class, 'id_merek', 'id_merek');
    }

    public function kendaraan(): HasMany
    {
        return $this->hasMany(Kendaraan::class, 'id_model', 'id_model');
    }

    // Banyak-ke-banyak lewat tabel kompatibilitas_suku_cadang
    public function sukuCadang(): BelongsToMany
    {
        return $this->belongsToMany(
            SukuCadang::class,
            'kompatibilitas_suku_cadang',
            'id_model',
            'id_suku_cadang'
        );
    }
}