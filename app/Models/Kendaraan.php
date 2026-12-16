<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';
    protected $primaryKey = 'id_kendaraan';
    public $timestamps = false;

    protected $fillable = ['id_pelanggan', 'id_model', 'no_polisi', 'no_rangka', 'km_terakhir'];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function modelKendaraan(): BelongsTo
    {
        return $this->belongsTo(ModelKendaraan::class, 'id_model', 'id_model');
    }

    public function workOrder(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'id_kendaraan', 'id_kendaraan');
    }
}