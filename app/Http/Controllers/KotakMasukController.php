<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKotakMasukRequest;
use App\Http\Requests\UpdateKotakMasukRequest;
use App\Models\KotakMasuk;
use App\Models\Toko;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class KotakMasukController extends Controller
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
            $data = KotakMasuk::with('toko')
                ->where('idperusahaan', Session::get('idperusahaan'))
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
        
        return view('kotak_masuk.index');  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $datatoko = Toko::where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        return view('kotak_masuk.form')
            ->with('datatoko', $datatoko); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreKotakMasukRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreKotakMasukRequest $request)
    {

        $post = KotakMasuk::create(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'idtoko' => empty($request->toko)?null:$request->toko, 
            'pesan' => $request->pesan, 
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
     * @param  \App\Models\KotakMasuk  $kotakMasuk
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = KotakMasuk::with('toko')
            ->where('id', $id)
            ->get();

        return view('kotak_masuk.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\KotakMasuk  $kotakMasuk
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = KotakMasuk::with('toko')
            ->where('id', $id)
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateKotakMasukRequest  $request
     * @param  \App\Models\KotakMasuk  $kotakMasuk
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateKotakMasukRequest $request)
    {
        $validator = \Validator::make($request->all(), [
            'pesan' => 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        $post = KotakMasuk::where('id', $request->id)->update(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'idtoko' => empty($request->toko)?null:$request->toko,
            'pesan' => $request->pesan, 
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
     * @param  \App\Models\KotakMasuk  $kotakMasuk
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = KotakMasuk::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
