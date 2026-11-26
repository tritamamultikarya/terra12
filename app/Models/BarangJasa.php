<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangJasa extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'nama', 'stok', 'idsatuan', 'harga_modal', 'harga', 'tipe', 'keterangan'];

    public function satuan()
    {
        return $this->hasMany(Satuan::class, 'id', 'idsatuan');
    }
}
