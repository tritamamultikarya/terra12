<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idperusahaan', 'nik', 'nama', 'jenis_kelamin', 'alamat', 'tanggal_lahir', 'foto', 'idtipepekerja', 'tanggal_masuk'];
}
