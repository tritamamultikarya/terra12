<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KotakMasuk extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idperusahaan', 'idtoko', 'pesan'];

    public function toko()
    {
        return $this->hasMany(Toko::class, 'id', 'idtoko');
    }
}
