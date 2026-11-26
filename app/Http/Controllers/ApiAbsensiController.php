<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Perusahaan;

class ApiAbsensiController extends Controller
{
    public function show(Request $request)
    {
        $data = Absensi::join('pegawais', 'pegawais.id', '=', 'absensis.idpegawai')
            ->where('absensis.idperusahaan', $request->idperusahaan)
            ->where('absensis.idpegawai', $request->idpegawai)
            ->where('absensis.tanggal', date('Y-m-d'))
            ->first();
            
        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
  
    }

    public function store(Request $request)
    {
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

        $dataperusahaan = Perusahaan::where('id', $request->idperusahaan)->first();
        $latp = $dataperusahaan['lat'];
        $longp = $dataperusahaan['long'];
        
        $jarak = $this->getDistanceBetweenPoints($latp, $longp, $request->lat, $request->long);

        if($jarak > $dataperusahaan['jarak_absensi']){
            return response()->json([
                'success' => false,
                'pesan' => 'Lokasi absensi maksimal '.$dataperusahaan['jarak_absensi'].' Km ',
            ]);
        }else{
            $dataabsensi = Absensi::where('absensis.idpegawai', $request->idpegawai)
                ->where('absensis.idperusahaan', $request->idperusahaan)
                ->where('absensis.tanggal', date('Y-m-d'))
                ->first();

            if(empty($dataabsensi)){
                $post = Absensi::updateOrCreate([
                    'idpegawai' => $request->idpegawai,
                    'tanggal' => date('Y-m-d'),
                ],
                [
                    'idpegawai' => $request->idpegawai, 
                    'idperusahaan' => $request->idperusahaan, 
                    'hari' => $dayList[$day],
                    'datang' => date('Y-m-d H:i:s'),
                    'izin' => $request->izin,
                    'keterangan' => $request->keterangan,
                    'lat' => $request->lat,
                    'long' => $request->long,
                    'foto' => $request->idpegawai."_".$request->file('image')->getClientOriginalName(),
                ]);
            }else{
                if($dataabsensi->izin!=null){
                    return response()->json([
                        'success' => false,
                        'pesan' => 'Anda telah melakukan absensi',
                    ]);
                }else{
                    $post = Absensi::updateOrCreate([
                        'idpegawai' => $request->idpegawai,
                        'tanggal' => date('Y-m-d'),
                    ],
                    [
                        'idpegawai' => $request->idpegawai, 
                        'pulang' => date('Y-m-d H:i:s'),
                    ]);
                }
                
            }

            if($post){
                $request->file('image')->move(public_path('images'), $request->idpegawai."_".$request->file('image')->getClientOriginalName());

                return response()->json([
                    'success' => true,
                    'pesan' => 'Absensi Berhasil',
                ]);
            }else{
                return response()->json([
                    'success' => false,
                    'pesan' => 'Absensi Gagal',
                ]);
            }
        }
    }

    public function izin(Request $request)
    {   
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

        $dataabsensi = Absensi::where('absensis.idpegawai', $request->idpegawai)
            ->where('absensis.idperusahaan', $request->idperusahaan)  
            ->where('absensis.tanggal', date('Y-m-d'))
            ->first();

        if(empty($dataabsensi)){
            $post = Absensi::updateOrCreate([
                'idpegawai' => $request->idpegawai,
                'tanggal' => date('Y-m-d'),
            ],
            [
                'idpegawai' => $request->idpegawai, 
                'idperusahaan' => $request->idperusahaan, 
                'hari' => $dayList[$day],
                'izin' => $request->izin,
                'keterangan' => $request->keterangan,
                'lat' => $request->lat,
                'long' => $request->long,
            ]);

            if($post){
                return response()->json([
                    'success' => true,
                    'pesan' => 'Absensi Berhasil',
                ]);
            }else{
                return response()->json([
                    'success' => false,
                    'pesan' => 'Absensi Gagal',
                ]);
            }
        }else{
            return response()->json([
                'success' => false,
                'pesan' => 'Anda telah melakukan absensi',
            ]);
        
        }

        
    }

    function getDistanceBetweenPoints($lat1, $lon1, $lat2, $lon2) {
        $theta = $lon1 - $lon2;
        $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $miles = $miles * 60 * 1.1515;
        $feet = $miles * 5280;
        $yards = $feet / 3;
        $kilometers = $miles * 1.609344;
        $meters = $kilometers * 1000;
        return $kilometers;
        // return compact('miles','feet','yards','kilometers','meters'); 
    }
}
