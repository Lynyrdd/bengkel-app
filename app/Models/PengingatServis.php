<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengingatServis extends Model
{
    protected $table = 'pengingat_servis';
    protected $primaryKey = 'id_pengingat';
    public $timestamps = false;

    // Tidak ada fillable: dibuat otomatis oleh trigger saat WO selesai.

    protected $casts = ['target_tanggal' => 'date'];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'id_wo', 'id_wo');
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }

    public function jasa(): BelongsTo
    {
        return $this->belongsTo(JasaServis::class, 'id_jasa', 'id_jasa');
    }
}