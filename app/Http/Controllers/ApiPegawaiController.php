<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class ApiPegawaiController extends Controller
{
    public function show(Request $request)
    {
        $data = Pegawai::join('perusahaans', 'perusahaans.id', '=', 'pegawais.idperusahaan')
            ->where('pegawais.id', $request->idpegawai)
            ->get();
            
        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
  
    }
}
