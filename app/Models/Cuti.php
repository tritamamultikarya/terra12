<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuti extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idperusahaan', 'idpegawai', 'tanggal_mulai', 'tanggal_akhir', 'jumlah', 'alasan_cuti'];
}
