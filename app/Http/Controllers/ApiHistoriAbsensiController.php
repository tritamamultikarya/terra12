<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Perusahaan;

class ApiHistoriAbsensiController extends Controller
{
    public function show(Request $request)
    {
        $data = Absensi::join('pegawais', 'pegawais.id', '=', 'absensis.idpegawai')
                ->where('absensis.idpegawai', $request->idpegawai)
                ->where('absensis.idperusahaan', $request->idperusahaan)
                // ->where('absensis.tanggal', date('Y-m-d'))
                ->whereDate('tanggal', '>=', $request->tanggalawal)
                ->whereDate('tanggal', '<=', $request->tanggalakhir)
                ->orderBy('tanggal', 'desc')
                ->get(['hari', 'tanggal', 'datang', 'pulang', 'izin', 'keterangan', 'absensis.foto', 'lat', 'long']);
            
        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
  
    }
}
