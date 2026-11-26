<?php

namespace App\Http\Controllers;

use App\Models\DeskripsiLainnya;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class DeskripsiLainyaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $data = DeskripsiLainnya::
                where('idperusahaan', Session::get('idperusahaan'))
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

        return view('deskripsi_lainnya.index'); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('deskripsi_lainnya.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $post = DeskripsiLainnya::create(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'nama_deskripsi' => $request->nama_deskripsi, 
            ]);
    
        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data = DeskripsiLainnya::
            where('id', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        return view('deskripsi_lainnya.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = DeskripsiLainnya::
            where('id', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $post = DeskripsiLainnya::where('id', $request->id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->update(
                [
                    'nama_deskripsi' => $request->nama_deskripsi, 
                ]);
    
        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = DeskripsiLainnya::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
