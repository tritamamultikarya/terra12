<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangJasaRequest;
use App\Http\Requests\UpdateBarangJasaRequest;
use App\Models\BarangJasa;
use App\Models\Satuan;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class BarangJasaController extends Controller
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
            $data = BarangJasa::
                with('satuan')
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                        
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('barang_jasa.index');  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $datasatuan = Satuan::
            get()
            ->pluck('nama','id');

        return view('barang_jasa.form')
            ->with('datasatuan', $datasatuan);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBarangJasaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBarangJasaRequest $request)
    {
        $post = BarangJasa::create(
        [
            'nama' => $request->nama, 
            'stok' => 0,
            'idsatuan' => $request->satuan, 
            'harga_modal' => $request->harga_modal,
            'harga' => $request->harga,
            'tipe' => $request->tipe, 
            'keterangan' => $request->keterangan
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
     * @param  \App\Models\BarangJasa  $barangJasa
     * @return \Illuminate\Http\Response
     */
    public function show(BarangJasa $barangJasa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BarangJasa  $barangJasa
     * @return \Illuminate\Http\Response
     */
    public function edit(BarangJasa $barangJasa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBarangJasaRequest  $request
     * @param  \App\Models\BarangJasa  $barangJasa
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBarangJasaRequest $request, BarangJasa $barangJasa)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BarangJasa  $barangJasa
     * @return \Illuminate\Http\Response
     */
    public function destroy(BarangJasa $barangJasa)
    {
        //
    }
}
