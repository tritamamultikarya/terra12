<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personil extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'nama', 
        'nohp', 
        'saldo_film_pendek', 
        'saldo_film_panjang'
    ];

    public function user()
    {
        return $this->hasMany(User::class, 'idpersonil', 'id');
    }

    public function detailpenjadwalan()
    {
        return $this->hasMany(DetailPenjadwalan::class, 'idpersonil', 'id');
    }
}
