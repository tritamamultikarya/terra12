<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKontrakKerjaRequest;
use App\Http\Requests\UpdateKontrakKerjaRequest;
use App\Models\KontrakKerja;
use App\Models\Pegawai;
use App\Models\TipePekerja;
use Illuminate\Http\Request;
use DataTables;
use Session;

class KontrakKerjaController extends Controller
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
            $data = KontrakKerja::join('pegawais', 'pegawais.id', '=', 'kontrak_kerjas.idpegawai')
                ->join('tipe_pekerjas', 'tipe_pekerjas.id', '=', 'pegawais.idtipepekerja')
                ->where('kontrak_kerjas.idperusahaan', Session::get('idperusahaan'))
                ->get(['kontrak_kerjas.*', 'pegawais.nama', 'tipe_pekerjas.nama_tipe']);
                
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal"  data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';

                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('kontrak_kerja.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('kontrak_kerja.form'); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreKontrakKerjaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreKontrakKerjaRequest $request)
    {
        $vtanggalmulai = explode("-", $request->tanggal_mulai);
        $tanggalmulai = $vtanggalmulai[2]."-".$vtanggalmulai[1]."-".$vtanggalmulai[0];

        $vtanggalselesai = explode("-", $request->tanggal_selesai);
        $tanggalselesai = $vtanggalselesai[2]."-".$vtanggalselesai[1]."-".$vtanggalselesai[0];

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            // 'idpegawai' => 'required',
            'lama_kontrak' => 'required',
            'tanggal_mulai' => 'required',
            'tanggal_selesai' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $data = KontrakKerja::where('idpegawai', $request->idpegawai)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('tanggal_selesai', '>=', $tanggalmulai)
            ->get();
        
        if(count($data)==0){
            $post = KontrakKerja::create([
                'idperusahaan' => Session::get('idperusahaan'),
                'idpegawai' => $request->idpegawai,
                'lama_kontrak' => $request->lama_kontrak, 
                'tanggal_mulai' => $tanggalmulai, 
                'tanggal_selesai' => $tanggalselesai,
            ]);
    
            if($post){
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
            }else{
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Kontrak belum selesai']);
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\KontrakKerja  $kontrakKerja
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = KontrakKerja::join('pegawais', 'pegawais.id', '=', 'kontrak_kerjas.idpegawai')
            ->join('tipe_pekerjas', 'tipe_pekerjas.id', '=', 'pegawais.idtipepekerja')
            ->where('kontrak_kerjas.id', $id)
            ->get(['kontrak_kerjas.*', 'pegawais.nama', 'tipe_pekerjas.nama_tipe']);

        return view('kontrak_kerja.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\KontrakKerja  $kontrakKerja
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = KontrakKerja::join('pegawais', 'pegawais.id', '=', 'kontrak_kerjas.idpegawai')
            ->where('kontrak_kerjas.id', $id)
            ->get(['kontrak_kerjas.*', 'pegawais.id as idpegawai', 'pegawais.nama']);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateKontrakKerjaRequest  $request
     * @param  \App\Models\KontrakKerja  $kontrakKerja
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateKontrakKerjaRequest $request)
    {
        $vtanggalmulai = explode("-", $request->tanggal_mulai);
        $tanggalmulai = $vtanggalmulai[2]."-".$vtanggalmulai[1]."-".$vtanggalmulai[0];

        $vtanggalselesai = explode("-", $request->tanggal_selesai);
        $tanggalselesai = $vtanggalselesai[2]."-".$vtanggalselesai[1]."-".$vtanggalselesai[0];

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            // 'idpegawai' => 'required',
            'lama_kontrak' => 'required',
            'tanggal_mulai' => 'required',
            'tanggal_selesai' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        // $data = KontrakKerja::where('idpegawai', $request->idpegawai)
        //     ->where('idperusahaan', Session::get('idperusahaan'))
        //     ->where('tanggal_selesai', '>=', $tanggalmulai)
        //     ->get();
        
        // if(count($data)==0){
            $post = KontrakKerja::where('id', $request->id)->update([
                'idperusahaan' => Session::get('idperusahaan'),
                'idpegawai' => $request->idpegawai,
                'lama_kontrak' => $request->lama_kontrak, 
                'tanggal_mulai' => $tanggalmulai, 
                'tanggal_selesai' => $tanggalselesai,
            ]);

            if($post){
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
            }else{
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        // }else{
        //     return response()->json(['success'=>false, 'pesan'=>'Kontrak belum selesai']);
        // }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\KontrakKerja  $kontrakKerja
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = KontrakKerja::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }

    public function datakaryawan(Request $request)
    {
       if($request->ajax()){
            $data = Pegawai::join('tipe_pekerjas', 'tipe_pekerjas.id', '=', 'pegawais.idtipepekerja')
                ->get(['pegawais.*', 'tipe_pekerjas.nama_tipe']);
                
            return Datatables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function formtablekaryawan(){
        return view('kontrak_kerja.datatable_karyawan');
    }
}
