<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePerusahaanRequest;
use App\Http\Requests\UpdatePerusahaanRequest;
use App\Models\Perusahaan;
use App\Models\User;
use App\Models\Provinsi;
use App\Models\Ppn;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\Hash;
use Session;

class PerusahaanController extends Controller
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
            $data = Perusahaan::join('provinsis', 'perusahaans.idprovinsi', '=', 'provinsis.id')
                ->join('kabupaten_kotas', 'perusahaans.idkabupatenkota', '=', 'kabupaten_kotas.id')
                ->get(['perusahaans.*', 'provinsis.nama as provinsi', 'kabupaten_kotas.nama as kabupatenkota']);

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
        
        return view('perusahaan.index');    
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dataprovinsi = Provinsi::pluck('nama', 'id');

        return view('perusahaan.form')
            ->with(compact('dataprovinsi')); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StorePerusahaanRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePerusahaanRequest $request)
    {
        $validator = \Validator::make($request->all(), [
            'nama_perusahaan' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'email' => 'required',
            'lat' => 'required',
            'long' => 'required',
            'provinsi' => 'required',
            'kabupaten_kota' => 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        $post = Perusahaan::create(
        [
            'nama' => $request->nama_perusahaan, 
            'alamat' => $request->alamat, 
            'no_telp' => $request->no_telp, 
            'email' => $request->email, 
            'lat' => $request->lat,
            'long' => $request->long,
            'idprovinsi' => $request->provinsi,
            'idkabupatenkota' => $request->kabupaten_kota,
            
        ]);

        if($post){
            Ppn::create([
                'idperusahaan' => $post->id,
                'jumlah' => 0,
            ]);

            User::create(
            [
                'name' => $post->nama,
                'username' => $request->email,
                'password' => Hash::make($request->no_telp),
                'idtoko' => null,
                'idperusahaan' => $post->id,
                'role' => 'Perusahaan',
            ]);

            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);

        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Perusahaan  $perusahaan
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Perusahaan::join('provinsis', 'perusahaans.idprovinsi', '=', 'provinsis.id')
            ->join('kabupaten_kotas', 'perusahaans.idkabupatenkota', '=', 'kabupaten_kotas.id')
            ->where('perusahaans.id', $id)
            ->get(['perusahaans.*', 'provinsis.nama as provinsi', 'kabupaten_kotas.nama as kabupatenkota']);

        return view('perusahaan.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Perusahaan  $perusahaan
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Perusahaan::join('provinsis', 'perusahaans.idprovinsi', '=', 'provinsis.id')
            ->join('kabupaten_kotas', 'perusahaans.idkabupatenkota', '=', 'kabupaten_kotas.id')
            ->where('perusahaans.id', $id)
            ->get(['perusahaans.*', 'provinsis.nama as provinsi', 'kabupaten_kotas.nama as kabupatenkota']);

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdatePerusahaanRequest  $request
     * @param  \App\Models\Perusahaan  $perusahaan
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePerusahaanRequest $request)
    {
        $validator = \Validator::make($request->all(), [
            'nama_perusahaan' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'email' => 'required',
            'lat' => 'required',
            'long' => 'required',
            'provinsi' => 'required',
            'kabupaten_kota' => 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        $post = Perusahaan::where('id', $request->id)->update(
        [
            'nama' => $request->nama_perusahaan, 
            'alamat' => $request->alamat, 
            'no_telp' => $request->no_telp, 
            'email' => $request->email, 
            'lat' => $request->lat,
            'long' => $request->long,
            'idprovinsi' => $request->provinsi,
            'idkabupatenkota' => $request->kabupaten_kota,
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
     * @param  \App\Models\Perusahaan  $perusahaan
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Perusahaan::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
