<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idperusahaan',
        'iduser', 
        'idproject', 
        'status', 
        'keterangan'
    ];

    public function project()
    {
        return $this->hasMany(Project::class, 'id', 'idproject');
    }

    // public function user()
    // {
    //     return $this->hasMany(User::class, 'id', 'iduser');
    // }

    public function user()
    {
        return $this->hasMany(User::class, 'id', 'iduser');
    }
}
