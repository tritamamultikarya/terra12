<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idpegawai', 'idperusahaan', 'hari', 'datang', 'pulang', 'izin', 'keterangan', 'lat', 'long', 'foto', 'tanggal'];
}
