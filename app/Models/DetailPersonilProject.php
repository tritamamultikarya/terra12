<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPersonilProject extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'idproject', 'iddetailfilmproject', 'idpersonil'];

    public function personil()
    {
        return $this->hasMany(Personil::class, 'id', 'idpersonil');
    }
}
