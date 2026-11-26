<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'idpenjadwalan',
        'idclient', 
        'client', 
        'idlokasi',
        'no_po',
        'file_po',
        'pekerjaan', 
        'rentang_waktu_awal', 
        'rentang_waktu_akhir', 
        'nominal', 
        'pic', 
        'no_telp_pic', 
        'no_telp_client', 
        'status', 
        'keterangan',
        'keterangan_status', 
        'iduser'
    ];

    public function clients()
    {
        return $this->hasMany(Client::class, 'id', 'idclient');
    }

    public function invoice()
    {
        return $this->hasMany(Invoice::class, 'idproject', 'id');
    }

    public function tracking()
    {
        return $this->belongsTo(Tracking::class, 'id', 'idproject');
    }
}
