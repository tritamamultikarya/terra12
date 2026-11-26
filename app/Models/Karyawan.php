<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'nik', 'nama', 'jenis_kelamin', 'no_hp', 'email', 'jabatan', 'foto'];

    public function user()
    {
        return $this->hasMany(User::class, 'idkaryawan', 'id');
    }
}
