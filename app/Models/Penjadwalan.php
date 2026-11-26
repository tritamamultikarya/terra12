<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjadwalan extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'label_header',
        'revisi', 
        'label_footer',
        'tanggal', 
    ];

    public function detailpenjadwalan()
    {
        return $this->hasMany(DetailPenjadwalan::class, 'idpenjadwalan', 'id');
    }
}
