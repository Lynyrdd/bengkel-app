<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailWoJasa extends Model
{
    protected $table = 'detail_wo_jasa';
    protected $primaryKey = 'id_detail_jasa';
    public $timestamps = false;

    protected $fillable = ['id_wo', 'id_jasa', 'harga_jasa_saat_itu'];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'id_wo', 'id_wo');
    }

    public function jasa(): BelongsTo
    {
        return $this->belongsTo(JasaServis::class, 'id_jasa', 'id_jasa');
    }
}