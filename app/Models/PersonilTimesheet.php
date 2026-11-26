<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonilTimesheet extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idtimesheet', 'idpersonil', 'reshoot_film_pendek', 'reshoot_film_panjang', 'produksi_film_pendek', 'produksi_film_panjang'];

    public function personil()
    {
        return $this->belongsTo(Personil::class, 'idpersonil', 'id');
    }

    public function timesheet()
    {
        return $this->hasMany(TimeSheet::class, 'id', 'idtimesheet');
    }

    
}
