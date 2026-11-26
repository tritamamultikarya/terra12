<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenilaianRequest;
use App\Http\Requests\UpdatePenilaianRequest;
use App\Models\Penilaian;
use App\Models\KriteriaPenilaian;
use App\Models\Nilai;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class PenilaianController extends Controller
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
            $data = Penilaian::join('pegawais', 'penilaians.idpegawai', '=', 'pegawais.id')
                ->join('kriteria_penilaians', 'penilaians.idkriteriapenilaian', '=', 'kriteria_penilaians.id')
                ->join('nilais', 'penilaians.idnilai', '=', 'nilais.id')
                ->where('penilaians.idperusahaan', Session::get('idperusahaan'))
                ->get(['penilaians.*', 'kriteria_penilaians.nama_kriteria', 'nilais.label', 'pegawais.nama', 'pegawais.id as idpegawai']);

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idpegawai.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->idpegawai.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idpegawai.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                        
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('penilaian.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $datakriteriapenilaian = KriteriaPenilaian::where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        $datapegawai = Pegawai::whereNotExists( function ($query) {
            $query->select(DB::raw(1))
                ->from('penilaians')
                ->whereRaw('penilaians.idpegawai = pegawais.id');
            })
        ->pluck('nama', 'id');
        
        $datanilai = Nilai::orderBy('id', 'desc')
            ->pluck('label', 'id');
            

        return view('penilaian.form')
            ->with('datakriteirapenilaian', $datakriteriapenilaian)
            ->with(compact('datapegawai'))
            ->with(compact('datanilai')); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StorePenilaianRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePenilaianRequest $request)
    {
        // print_r($request->all());
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'kriteria.*'  => "required|string|distinct",
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $dataexists = Penilaian::where('idpegawai', $request->karyawan)->exists();
        
        if(!$dataexists){
            $berhasil = 0;
            for ($i=0; $i < count($request->kriteria); $i++) { 
                $post = Penilaian::create([
                    'idperusahaan' => Session::get('idperusahaan'),
                    'idpegawai' => $request->karyawan, 
                    'idkriteriapenilaian' => $request->kriteria[$i], 
                    'idnilai' => $request->nilai[$request->kriteria[$i]],
                ]);

                if($post){
                    $berhasil = 1;
                }else{
                    $berhasil = 0;
                    break;
                }
            }

            if($berhasil==1){
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
            }else{
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data sudah ada']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Penilaian::join('pegawais', 'penilaians.idpegawai', '=', 'pegawais.id')
                ->join('kriteria_penilaians', 'penilaians.idkriteriapenilaian', '=', 'kriteria_penilaians.id')
                ->join('nilais', 'penilaians.idnilai', '=', 'nilais.id')
                ->where('penilaians.idperusahaan', Session::get('idperusahaan'))
                ->where('idpegawai', $id)
                ->get(['penilaians.*', 'kriteria_penilaians.nama_kriteria', 'nilais.label', 'pegawais.nama', 'pegawais.id as idpegawai']);

        $datapegawai = Pegawai::where('id', $id)->get();
        // print_r($datapegawai);

        return view('penilaian.show')
            ->with('data', $data)
            ->with('datapegawai', $datapegawai);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Penilaian::join('pegawais', 'penilaians.idpegawai', '=', 'pegawais.id')
                ->join('kriteria_penilaians', 'penilaians.idkriteriapenilaian', '=', 'kriteria_penilaians.id')
                ->join('nilais', 'penilaians.idnilai', '=', 'nilais.id')
                ->where('penilaians.idperusahaan', Session::get('idperusahaan'))
                ->where('idpegawai', $id)
                ->get(['penilaians.*', 'kriteria_penilaians.nama_kriteria', 'nilais.label', 'pegawais.nama', 'pegawais.id as idpegawai']);

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdatePenilaianRequest  $request
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePenilaianRequest $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'kriteria.*'  => "required|string|distinct",
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $berhasil = 0;
        for ($i=0; $i < count($request->kriteria); $i++) { 
            $post = Penilaian::where('idpegawai', $request->karyawan)
                ->where('id', $request->idpenilaian[$request->kriteria[$i]])
                ->update([
                    'idperusahaan' => Session::get('idperusahaan'),
                    'idpegawai' => $request->karyawan, 
                    'idkriteriapenilaian' => $request->kriteria[$i], 
                    'idnilai' => $request->nilai[$request->kriteria[$i]],
                ]);

            if($post){
                $berhasil = 1;
            }else{
                $berhasil = 0;
                break;
            }
        }

        if($berhasil==1){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Penilaian::where('idpegawai', $id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
