<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailFilmProject extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idperusahaan', 'idambildari', 'idbarang', 'idproject', 'idpersonil', 'tipe_film', 'ambil', 'produksi', 'sisa', 'gagal', 'keterangan', 'tanggal'];

    public function project()
    {
        return $this->hasMany(Project::class, 'id', 'idproject');
    }

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id', 'idbarang');
    }

    public function personil()
    {
        return $this->hasMany(Personil::class, 'id', 'idpersonil');
    }

    public function ambildari()
    {
        return $this->hasMany(Personil::class, 'id', 'idambildari');
    }
}
