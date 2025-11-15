<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Golongan extends Model
{
    protected $table = 'golongan';
    protected $primaryKey = 'id_golongan';
    public $timestamps = false;

    protected $fillable = [
        'id_golongan',
        'nama_golongan',
        'pangkat',
    ];
}
