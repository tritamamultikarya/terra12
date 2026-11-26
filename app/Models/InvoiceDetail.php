<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'idperusahaan',
        'idinvoice',
        'idpekerjaan', 
        'iddeskripsiitem', 
        'qty', 
        'idsatuan', 
        'harga', 
        'total_harga', 
        'tanggal',
        'tanggal_pekerjaan'
    ];

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'idsatuan', 'id');
    }

    public function pekerjaans()
    {
        return $this->belongsTo(Pekerjaan::class, 'idpekerjaan', 'id');
    }

    public function deskripsiitem()
    {
        return $this->belongsTo(DeskripsiItem::class, 'iddeskripsiitem', 'id');
    }
}
