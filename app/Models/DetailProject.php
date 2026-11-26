<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailProject extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idproject', 'nama', 'keterangan', 'harga', 'qty', 'idsatuan', 'amount', 'tanggal'];

    public function project()
    {
        return $this->hasMany(Project::class, 'id', 'idproject');
    }

    public function satuan()
    {
        return $this->hasMany(Satuan::class, 'id', 'idsatuan');
    }
}
