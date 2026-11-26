<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KabupatenKota;

class DaerahController extends Controller
{
    public function showkabupatenkota($id)
    {
        $datakabupaten = KabupatenKota::where('idprovinsi', $id)->get();
        return $datakabupaten;
    }
}
