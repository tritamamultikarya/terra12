<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipePekerja extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'nama_tipe'];
}
