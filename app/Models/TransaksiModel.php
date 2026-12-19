<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiModel extends Model
{
    protected $table = 'tb_trx_belanja';

    protected $primaryKey = 'id_trx_belanja';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_trx_belanja',
        'tgl_trx',
        'no_barcode',
        'nik',
        'nama',
        'nominal',
        'kategori',
        'inputor',
    ];
}
