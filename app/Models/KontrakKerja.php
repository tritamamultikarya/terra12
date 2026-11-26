<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontrakKerja extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idperusahaan', 'idpegawai', 'lama_kontrak', 'tanggal_mulai', 'tanggal_selesai'];
}
