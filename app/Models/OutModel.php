<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutModel extends Model
{
    protected $table = 'tb_out';
    protected $primaryKey = 'id_out';
    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = ['id_out', 'item_cd', 'tgl_out', 'qty_out'];
}
