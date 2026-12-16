<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    protected $table = 'work_order';
    protected $primaryKey = 'id_wo';
    public $timestamps = false;

    // Hanya data pendaftaran. Status, mekanik, dan total diatur SP/trigger.
    protected $fillable = ['id_kendaraan', 'nomor_antrean', 'km_masuk'];

    protected $casts = [
        'tanggal_masuk'   => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }

    public function mekanik(): BelongsTo
    {
        return $this->belongsTo(Mekanik::class, 'id_mekanik', 'id_mekanik');
    }

    public function detailJasa(): HasMany
    {
        return $this->hasMany(DetailWoJasa::class, 'id_wo', 'id_wo');
    }

    public function detailSukuCadang(): HasMany
    {
        return $this->hasMany(DetailWoSukuCadang::class, 'id_wo', 'id_wo');
    }

    public function log(): HasMany
    {
        return $this->hasMany(LogAktivitasWo::class, 'id_wo', 'id_wo');
    }

    public function pengingat(): HasMany
    {
        return $this->hasMany(PengingatServis::class, 'id_wo', 'id_wo');
    }
}