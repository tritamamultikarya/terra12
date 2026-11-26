<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeskripsiLainnya extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'nama_deskripsi'
    ];
}
