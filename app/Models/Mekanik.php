<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mekanik extends Model
{
    protected $table = 'mekanik';
    protected $primaryKey = 'id_mekanik';
    public $timestamps = false;

    protected $fillable = ['kode_mekanik', 'nama_mekanik', 'persentase_komisi', 'status_aktif'];

    protected $casts = ['status_aktif' => 'boolean'];

    public function workOrder(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'id_mekanik', 'id_mekanik');
    }
}