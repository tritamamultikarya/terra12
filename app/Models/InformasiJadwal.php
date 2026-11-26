<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiJadwal extends Model
{
    protected $fillable = [
        'id', 
        'idperusahaan',
        'pembuka', 
        'penutup'
    ];
}
