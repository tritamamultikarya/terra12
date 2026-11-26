<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDaerahProjectRequest;
use App\Http\Requests\UpdateDaerahProjectRequest;
use App\Models\DaerahProject;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class DaerahProjectController extends Controller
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
            $data = DaerahProject::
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
        
        return view('daerah_project.index'); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('daerah_project.form');
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDaerahProjectRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDaerahProjectRequest $request)
    {
        $post = DaerahProject::create(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'nama_daerah' => $request->nama_daerah, 
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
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
     * @param  \App\Models\DaerahProject  $daerahProject
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->where('id', $id)
            ->get();
            
        return view('daerah_project.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DaerahProject  $daerahProject
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->where('id', $id)
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDaerahProjectRequest  $request
     * @param  \App\Models\DaerahProject  $daerahProject
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDaerahProjectRequest $request)
    {
        $post = DaerahProject::where('id', $request->id)->update(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'nama_daerah' => $request->nama_daerah, 
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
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
        $post = DaerahProject::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
