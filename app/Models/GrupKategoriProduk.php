<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrupKategoriProduk extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idperusahaan', 'idtoko', 'idkategoriproduk', 'idproduk'];

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id', 'idproduk');
    }
}
