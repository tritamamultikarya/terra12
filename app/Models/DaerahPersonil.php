<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaerahPersonil extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'idpersonil', 
        'iddaerahproject', 
        'status'
    ];

    public function personil()
    {
        return $this->hasMany(Personil::class, 'id', 'idpersonil');
    }

    public function daerahproject()
    {
        return $this->hasMany(DaerahProject::class, 'id', 'iddaerahproject');
    }
}
