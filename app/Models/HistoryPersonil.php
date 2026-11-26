<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryPersonil extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'idpersonilpengirim', 
        'status', 
        'jumlah', 
        'keterangan', 
        'idpersonilpenerima'
    ];

    public function personil()
    {
        return $this->hasMany(Personil::class, 'id', 'idpersonilpengirim')->orderBy('created_at', 'desc');
    }

    public function personilpenerima()
    {
        return $this->hasMany(Personil::class, 'id', 'idpersonilpenerima')->orderBy('created_at', 'desc');
    }
}
