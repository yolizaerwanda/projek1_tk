<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Retur extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'returs';

    public $timestamps = true;

    protected $fillable = [

        'nomor_retur',

        'nama_sales',

        'nama_toko',

        'alamat_toko',

        'total_retur',

        'foto_nota',

        'tanggal_retur',

        'tanggal_terima',

        'status',

    ];

}