<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasukKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'idbarang', 
        'idkategoribarang', 
        'jenis', 
        'jumlah', 
        'idpersonil', 
        'iddaerahproject', 
        'tanggal', 
        'keterangan'
    ];
}
