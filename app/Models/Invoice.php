<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'idproject', 
        'nomor', 
        'po_number', 
        'kwitansi_number', 
        'harga_project', 
        'ppn', 
        'pph', 
        'total', 
        'tanggal_buat', 
        'tanggal_kadaluarsa', 
        'tanggal_pelunasan',
        'additional',
    ];

    public function project()
    {
        return $this->hasMany(Project::class, 'id', 'idproject');
    }

    public function invoicedetail()
    {
        return $this->hasMany(InvoiceDetail::class, 'idinvoice', 'id');
    }

    public function invoicelainnya()
    {
        return $this->hasMany(InvoiceLainnya::class, 'idinvoice', 'id');
    }

    // public function invoicedetail()
    // {
    //     return $this->hasMany(InvoiceDetail::class, 'idinvoice', 'id');
    // }


}
