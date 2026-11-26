<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDaerahPersonilRequest;
use App\Http\Requests\UpdateDaerahPersonilRequest;
use App\Models\DaerahPersonil;
use App\Models\Personil;
use App\Models\DaerahProject;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class DaerahPersonilController extends Controller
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
        $data = DaerahPersonil::
                with('personil')
                ->with('daerahproject')
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->get();

        if($request->ajax()){
            // $data = DaerahPersonil::
            //     with('personil')
            //     ->with('daerahproject')
            //     ->get();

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

        $daerahproject = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get();
        
        return view('daerah_personil.index')
            ->with('daerahpersonil', $data)
            ->with('daerahproject', $daerahproject); 
    }

    public function datadaerah(){
        $daerahpersonil = DaerahPersonil::
            where('idperusahaan', Session::get('idperusahaan'))
                ->with('personil')
                ->with('daerahproject')
                ->get();
            
        $daerahproject = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get();
        
        return [
            "daerahproject" => $daerahproject,
            "daerahpersonil" => $daerahpersonil
        ];
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        $datadaerah = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_daerah','id');

        return view('daerah_personil.form')
            ->with('datapersonil', $datapersonil)
            ->with('datadaerah', $datadaerah);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDaerahPersonilRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDaerahPersonilRequest $request)
    {
        $post = DaerahPersonil::create(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'idpersonil' => $request->personil, 
                'iddaerahproject' => $request->daerah_project,
                'status' => $request->status,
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
     * @param  \App\Models\DaerahPersonil  $daerahPersonil
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = DaerahPersonil::
            with('personil')
            ->with('daerahproject')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('id', $id)
            ->get();

        return view('daerah_personil.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DaerahPersonil  $daerahPersonil
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = DaerahPersonil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->where('id', $id)
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDaerahPersonilRequest  $request
     * @param  \App\Models\DaerahPersonil  $daerahPersonil
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDaerahPersonilRequest $request)
    {
        $post = DaerahPersonil::where('id', $request->id)->update(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'idpersonil' => $request->personil, 
                'iddaerahproject' => $request->daerah_project,
                'status' => $request->status,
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
     * @param  \App\Models\DaerahPersonil  $daerahPersonil
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = DaerahPersonil::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
