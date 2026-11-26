<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'id', 
        'idperusahaan',
        'nama_perusahaan', 
        'alamat', 
        'pic', 
        'no_telp', 
        'pic_client', 
        'no_telp_client',
         'email'
    ];
}
