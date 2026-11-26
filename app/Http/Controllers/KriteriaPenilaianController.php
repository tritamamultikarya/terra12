<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKriteriaPenilaianRequest;
use App\Http\Requests\UpdateKriteriaPenilaianRequest;
use App\Models\KriteriaPenilaian;
use Illuminate\Http\Request;
use DataTables;
use Session;

class KriteriaPenilaianController extends Controller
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
            $data = KriteriaPenilaian::where('kriteria_penilaians.idperusahaan', Session::get('idperusahaan'))
                ->get();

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
        
        return view('kriteria_penilaian.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('kriteria_penilaian.form'); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreKriteriaPenilaianRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreKriteriaPenilaianRequest $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'nama_kriteria' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $post = KriteriaPenilaian::create([
            'idperusahaan' => Session::get('idperusahaan'),
            'nama_kriteria' => $request->nama_kriteria, 
        ]);

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\KriteriaPenilaian  $kriteriaPenilaian
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = KriteriaPenilaian::where('id', $id)
            ->get();
        return view('kriteria_penilaian.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\KriteriaPenilaian  $kriteriaPenilaian
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = KriteriaPenilaian::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateKriteriaPenilaianRequest  $request
     * @param  \App\Models\KriteriaPenilaian  $kriteriaPenilaian
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateKriteriaPenilaianRequest $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'nama_kriteria' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $post = KriteriaPenilaian::where('id', $request->id)->update([
            'idperusahaan' => Session::get('idperusahaan'),
            'nama_kriteria' => $request->nama_kriteria, 
        ]);

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\KriteriaPenilaian  $kriteriaPenilaian
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = KriteriaPenilaian::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
