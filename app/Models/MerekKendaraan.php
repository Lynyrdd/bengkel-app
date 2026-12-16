<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MerekKendaraan extends Model
{
    protected $table = 'merek_kendaraan';
    protected $primaryKey = 'id_merek';
    public $timestamps = false;

    protected $fillable = ['nama_merek'];

    public function model(): HasMany
    {
        return $this->hasMany(ModelKendaraan::class, 'id_merek', 'id_merek');
    }
}