<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idperusahaan', 'idpegawai', 'idkriteriapenilaian', 'idnilai'];
}
