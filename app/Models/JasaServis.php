<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JasaServis extends Model
{
    protected $table = 'jasa_servis';
    protected $primaryKey = 'id_jasa';
    public $timestamps = false;

    protected $fillable = ['kode_jasa', 'nama_jasa', 'harga_jasa', 'interval_km', 'interval_bulan'];
}