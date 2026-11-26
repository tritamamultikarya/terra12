<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiBerandaController extends Controller
{
    public function tanggal()
    {
        $tanggal = date("d/m/Y");
        $tgl = date("Y-m-d");
        $day = date('D', strtotime($tgl));
        $dayList = array(
            'Sun' => 'Minggu',
            'Mon' => 'Senin',
            'Tue' => 'Selasa',
            'Wed' => 'Rabu',
            'Thu' => 'Kamis',
            'Fri' => 'Jumat',
            'Sat' => 'Sabtu'
        );

        return response()->json([
            'hari' => $dayList[$day],
            'tanggal' => $tanggal,
        ]);
    }
}
