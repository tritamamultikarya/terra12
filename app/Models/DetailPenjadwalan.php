<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenjadwalan extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'id', 
        'idperusahaan',
        'idpenjadwalan', 
        'idclient',
        'iddaerahproject',
        'idpersonil',
        'idpekerjaan',
        'waktu',
        'keterangan',
        'tanggal'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'idclient', 'id');
    }

    public function personil()
    {
        return $this->belongsTo(Personil::class, 'idpersonil', 'id');
    }

    public function pekerjaan()
    {
        return $this->belongsTo(Pekerjaan::class, 'idpekerjaan', 'id');
    }

    public function daerahproject()
    {
        return $this->belongsTo(DaerahProject::class, 'iddaerahproject', 'id');
    }
}
