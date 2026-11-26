<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Isotop extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'kode_isotop', 
        'no_seri_camera', 
        'tanggal_awal_isotop', 
        'currie_awal', 
        'iddaerahproject',
        'decay_chart'
    ];

    public function daerahproject()
    {
        return $this->hasMany(DaerahProject::class, 'id', 'iddaerahproject');
    }

}
