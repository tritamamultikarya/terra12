<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAbsensiRequest;
use App\Http\Requests\UpdateAbsensiRequest;
use App\Models\Absensi;
use Illuminate\Http\Request;
use DataTables;
use Session;

class AbsensiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()){

            $data = Absensi::join('pegawais', 'pegawais.id', '=', 'absensis.idpegawai')
                ->where('absensis.idperusahaan', Session::get('idperusahaan'))
                ->whereDate('absensis.tanggal', '>=', $this->converttanggal($request->tanggalawal))
                ->whereDate('absensis.tanggal', '<=', $this->converttanggal($request->tanggalakhir))
                ->get([
                    'absensis.id', 
                    'pegawais.nik', 
                    'pegawais.nama', 
                    'absensis.hari', 
                    'absensis.datang', 
                    'absensis.pulang', 
                    'absensis.izin', 
                    'absensis.keterangan', 
                    'absensis.tanggal'
                ]);
            // print_r($data);

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="edit btn btn-warning btn-sm detailData">Detail</a>';
                        // $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';

                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('absensi.index');   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAbsensiRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Absensi  $absensi
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Absensi::join('pegawais', 'pegawais.id', '=', 'absensis.idpegawai')
            // ->where('absensis.idperusahaan', $request->idperusahaan)
            ->where('absensis.id', $id)
            ->get(['absensis.*', 'pegawais.nik', 'pegawais.nama']);

        // print_r($data);
        // echo "tes";
        return view('absensi.show')->with('data', $data);   
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Absensi  $absensi
     * @return \Illuminate\Http\Response
     */
    public function edit(Absensi $absensi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAbsensiRequest  $request
     * @param  \App\Models\Absensi  $absensi
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAbsensiRequest $request, Absensi $absensi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Absensi  $absensi
     * @return \Illuminate\Http\Response
     */
    public function destroy(Absensi $absensi)
    {
        //
    }

    public function laporan($tanggalawal, $tanggalakhir)
    {
        $data = Absensi::join('pegawais', 'pegawais.id', '=', 'absensis.idpegawai')
            ->where('absensis.idperusahaan', Session::get('idperusahaan'))
            ->whereDate('absensis.tanggal', '>=', $this->converttanggal($tanggalawal))
            ->whereDate('absensis.tanggal', '<=', $this->converttanggal($tanggalakhir))
            ->get([
                'absensis.id', 
                'pegawais.nik', 
                'pegawais.nama', 
                'absensis.hari', 
                'absensis.datang', 
                'absensis.pulang', 
                'absensis.izin', 
                'absensis.keterangan', 
                'absensis.tanggal'
            ]);

        return view('absensi.laporan')->with('data', $data)
            ->with('tanggalawal', $tanggalawal)
            ->with('tanggalakhir', $tanggalakhir);   
    }

    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data['2']."-".$data['1']."-".$data[0];
    }
}
