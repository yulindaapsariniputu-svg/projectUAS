<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'tb_order';

    protected $primaryKey = 'id_order';

    public $timestamps = false;

    protected $fillable = [
        'nama_pelanggan',
        'nomor_wa',
        'tanggal',
        'id_layanan',
        'berat'
    ];
}
