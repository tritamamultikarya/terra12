<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceLainnya extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'idinvoice',
        'idperusahaan',
        'iddeskripsilainnya',
        'jenis',
        'nominal',
        'total'
    ]; 
    
    public function deskripsilainnya()
    {
        return $this->belongsTo(DeskripsiLainnya::class, 'iddeskripsilainnya', 'id');
    }
}