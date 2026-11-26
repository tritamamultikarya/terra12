<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'nama', 'alamat', 'no_telp' ,'email', 'lat', 'long', 'idprovinsi', 'idkabupatenkota'];
}
