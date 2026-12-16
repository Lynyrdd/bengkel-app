<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SukuCadang extends Model
{
    protected $table = 'suku_cadang';
    protected $primaryKey = 'id_suku_cadang';
    public $timestamps = false;

    protected $fillable = ['id_kategori', 'kode_part', 'nama_part', 'harga_jual', 'stok'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriSukuCadang::class, 'id_kategori', 'id_kategori');
    }

    // Model kendaraan yang cocok dengan part ini
    public function modelKompatibel(): BelongsToMany
    {
        return $this->belongsToMany(
            ModelKendaraan::class,
            'kompatibilitas_suku_cadang',
            'id_suku_cadang',
            'id_model'
        );
    }
}