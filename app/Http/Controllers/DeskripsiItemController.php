<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeskripsiItemRequest;
use App\Models\DeskripsiItem;
use Illuminate\Http\Request;
use App\Models\Personil;
use DataTables;
use Session;
use DB;

class DeskripsiItemController extends Controller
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
            $data = DeskripsiItem::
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

        return view('deskripsi_item.index'); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('deskripsi_item.form');
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDeskripsiItemRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DeskripsiItemRequest $request)
    {
        $post = DeskripsiItem::create(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'nama_item' => $request->nama_item, 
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
     * @param  \App\Models\DeskripsiItem  $deskripsiItem
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = DeskripsiItem::
            where('id', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        return view('deskripsi_item.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DeskripsiItem  $deskripsiItem
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = DeskripsiItem::
            where('id', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDeskripsiItemRequest  $request
     * @param  \App\Models\DeskripsiItem  $deskripsiItem
     * @return \Illuminate\Http\Response
     */
    public function update(DeskripsiItemRequest $request)
    {
        $post = DeskripsiItem::where('id', $request->id)
        ->where('idperusahaan', Session::get('idperusahaan'))
        ->update(
            [
                'nama_item' => $request->nama_item, 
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
     * @param  \App\Models\DaerahProject  $daerahProject
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = DeskripsiItem::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
