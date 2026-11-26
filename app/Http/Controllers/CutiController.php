<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCutiRequest;
use App\Http\Requests\UpdateCutiRequest;
use App\Models\Cuti;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class CutiController extends Controller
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
            $data = Pegawai::leftJoin('cutis', 'cutis.idpegawai', '=', 'pegawais.id')
                ->selectRaw('pegawais.id as idpegawai, pegawais.nik, pegawais.nama, ifnull(sum(cutis.jumlah), 0) as jumlah_cuti, (12 - ifnull(sum(cutis.jumlah), 0)) as sisa_cuti')
                ->where('pegawais.idperusahaan', Session::get('idperusahaan'))
                ->groupBy(['pegawais.id', 'pegawais.nik', 'pegawais.nama'])
                ->get();
            // $data = Cuti::join('pegawais', 'penilaians.idpegawai', '=', 'pegawais.id')
            //     ->where('penilaians.idperusahaan', Session::get('idperusahaan'))
               

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        // $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idpegawai.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                        // $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->idpegawai.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                        $btn = ' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idpegawai.'" data-nama="'.$row->nama.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                        
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('cuti.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('cuti.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCutiRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCutiRequest $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'tanggal_mulai' => 'required',
            'tanggal_akhir' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $vtanggalmulai = explode("-", $request->tanggal_mulai);
        $tanggalmulai = $vtanggalmulai[2]."-".$vtanggalmulai[1]."-".$vtanggalmulai[0];

        $vtanggalakhir = explode("-", $request->tanggal_akhir);
        $tanggalakhir = $vtanggalakhir[2]."-".$vtanggalakhir[1]."-".$vtanggalakhir[0];

        $date1=date_create($tanggalmulai);
        $date2=date_create($tanggalakhir);
        $diff=date_diff($date1,$date2);
        $jumlahhari = $diff->format("%a")+1;

        $datacuti = Cuti::selectRaw('ifnull(sum(cutis.jumlah), 0) as jumlah_cuti')
            ->where('idpegawai', $request->idpegawai)
            ->first();

        $cekjumlahcuti = $jumlahhari + $datacuti->jumlah_cuti;
        // print_r($datacuti->jumlah_cuti);

        if($cekjumlahcuti > 12){
            return response()->json(['success'=>false, 'pesan'=>'Anda tidak dapat mengambil cuti atau pengambilan cuti melebihi batas, maksimal cuti 12x']);
        }else{
            $post = Cuti::create([
                'idperusahaan' => Session::get('idperusahaan'),
                'idpegawai' => $request->idpegawai,
                'tanggal_mulai' => $tanggalmulai, 
                'tanggal_akhir' => $tanggalakhir, 
                'jumlah' => $jumlahhari, 
                'alasan_cuti' => $request->alasan_cuti
            ]);
    
            if($post){
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
            }else{
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Cuti  $cuti
     * @return \Illuminate\Http\Response
     */
    public function show(Cuti $cuti)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Cuti  $cuti
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Cuti::join('pegawais', 'cutis.idpegawai', '=', 'pegawais.id')
            ->where('cutis.idperusahaan', Session::get('idperusahaan'))
            ->where('cutis.id', $id)
            ->get(['cutis.*']);

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCutiRequest  $request
     * @param  \App\Models\Cuti  $cuti
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCutiRequest $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'tanggal_mulai' => 'required',
            'tanggal_akhir' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $vtanggalmulai = explode("-", $request->tanggal_mulai);
        $tanggalmulai = $vtanggalmulai[2]."-".$vtanggalmulai[1]."-".$vtanggalmulai[0];

        $vtanggalakhir = explode("-", $request->tanggal_akhir);
        $tanggalakhir = $vtanggalakhir[2]."-".$vtanggalakhir[1]."-".$vtanggalakhir[0];

        $date1=date_create($tanggalmulai);
        $date2=date_create($tanggalakhir);
        $diff=date_diff($date1,$date2);
        $jumlahhari = $diff->format("%a")+1;

        $datacuti = Cuti::selectRaw('ifnull(sum(cutis.jumlah), 0) as jumlah_cuti')
            ->where('idpegawai', $request->idpegawai)
            ->first();

        $cekjumlahcuti = $jumlahhari + $datacuti->jumlah_cuti;
        // print_r($datacuti->jumlah_cuti);

        if($cekjumlahcuti > 12){
            return response()->json(['success'=>false, 'pesan'=>'Anda tidak dapat mengambil cuti atau pengambilan cuti melebihi batas, maksimal cuti 12x']);
        }else{
            $post = Cuti::where('id', $request->id)->update([
                'idperusahaan' => Session::get('idperusahaan'),
                'idpegawai' => $request->idpegawai,
                'tanggal_mulai' => $tanggalmulai, 
                'tanggal_akhir' => $tanggalakhir, 
                'jumlah' => $jumlahhari, 
                'alasan_cuti' => $request->alasan_cuti
            ]);
    
            if($post){
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
            }else{
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Cuti  $cuti
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Cuti::where('id', $id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }

    public function datacuti(Request $request, $id)
    {
        if($request->ajax()){
                
            $data = Cuti::where('cutis.idperusahaan', Session::get('idperusahaan'))
                ->where('cutis.idpegawai', $id)
                ->get(['cutis.*']);

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="static" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                        // $btn = ' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idpegawai.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                        
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
    }
}
