<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitasWo extends Model
{
    protected $table = 'log_aktivitas_wo';
    protected $primaryKey = 'id_log';   // PK aslinya (id_log, waktu_log) karena partisi
    public $timestamps = false;

    // Tidak ada fillable: log ditulis trigger, aplikasi hanya membaca.

    protected $casts = ['waktu_log' => 'datetime'];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'id_wo', 'id_wo');
    }
}