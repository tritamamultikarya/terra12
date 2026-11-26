<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'nama_barang', 
        'idkategoribarang', 
        'no_seri', 
        'habis_pakai', 
        'stok_barang', 
        'stok', 
        'idsatuan', 
        'keterangan',
        'tanggal_kalibrasi',
        'expired_kalibrasi',
    ];

    public function kategoribarang()
    {
        return $this->hasMany(KategoriBarang::class, 'id', 'idkategoribarang');
    }

    public function satuan()
    {
        return $this->hasMany(Satuan::class, 'id', 'idsatuan');
    }
}
