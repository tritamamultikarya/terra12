<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSheet extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'idclient',
        'idprojectclient',
        'nama_project',
        'iddaerahproject',
        'lokasi',
        'idpekerjaan',
        'shift',
        'idfilmpendek',
        'ambil_film_pendek',
        'produksi_film_pendek',
        'kembali_film_pendek',
        'aktual_film_pendek',
        'sisa_film_pendek',
        'gagal_film_pendek',
        'idfilmpanjang',
        'ambil_film_panjang',
        'produksi_film_panjang',
        'kembali_film_panjang',
        'aktual_film_panjang',
        'sisa_film_panjang',
        'gagal_film_panjang',
        'ambil_penetrant',
        'produksi_penetrant',
        'kembali_penetrant',
        'ambil_developer',
        'produksi_developer',
        'kembali_developer',
        'ambil_cleaner',
        'produksi_cleaner',
        'kembali_cleaner',
        'sisa_penetrant',
        'sisa_developer',
        'sisa_cleaner',
        'ambil_white_penetrant',
        'produksi_white_penetrant',
        'kembali_white_penetrant',
        'ambil_black_penetrant',
        'produksi_black_penetrant',
        'kembali_black_penetrant',
        'sisa_white_penetrant',
        'sisa_black_penetrant',
        'ambil_lainnya',
        'produksi_lainnya',
        'kembali_lainnya',
        'operasional_cost',
        'kendaraan',
        'keterangan',
        'keterangan_daily',
        'tanggal',
        'status',
        'status_daily',
        'idpersonil',
        'idisotop',
        'idsurvey'
    ];

    public function client()
    {
        return $this->hasMany(Client::class, 'id', 'idclient')->orderBy('nama_perusahaan', 'asc');
    }

    public function project()
    {
        return $this->hasMany(ProjectClient::class, 'id', 'idprojectclient');
    }

    public function daerahproject()
    {
        return $this->hasMany(DaerahProject::class, 'id', 'iddaerahproject');
    }

    public function dataclient()
    {
        return $this->belongsTo(Client::class, 'idclient', 'id');
    }

    // public function personil()
    // {
    //     return $this->hasMany(Personil::class, 'id', 'idpersonil')->using(PersonilTimesheet::class);
    // }

    public function personiltimesheet()
    {
        return $this->hasMany(PersonilTimesheet::class, 'idtimesheet', 'id');
    }

    public function pekerjaan()
    {
        return $this->hasMany(Pekerjaan::class, 'id', 'idpekerjaan');
    }

    public function filmpendek()
    {
        return $this->hasMany(Barang::class, 'id', 'idfilmpendek');
    }

    public function filmpanjang()
    {
        return $this->hasMany(Barang::class, 'id', 'idfilmpanjang');
    }

    public function kamera()
    {
        return $this->hasMany(Isotop::class, 'id', 'idisotop');
    }

    public function survey()
    {
        return $this->hasMany(Barang::class, 'id', 'idsurvey');
    }
}
