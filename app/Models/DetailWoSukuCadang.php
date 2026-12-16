<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailWoSukuCadang extends Model
{
    protected $table = 'detail_wo_suku_cadang';
    protected $primaryKey = 'id_detail_part';
    public $timestamps = false;

    protected $fillable = ['id_wo', 'id_suku_cadang', 'qty', 'harga_jual_saat_itu'];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'id_wo', 'id_wo');
    }

    public function sukuCadang(): BelongsTo
    {
        return $this->belongsTo(SukuCadang::class, 'id_suku_cadang', 'id_suku_cadang');
    }
}