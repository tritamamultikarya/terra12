<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDetailProjectRequest;
use App\Http\Requests\UpdateDetailProjectRequest;
use App\Models\DetailProject;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class DetailProjectController extends Controller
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
            $data = DetailProject::
                with('satuan')
                ->where('idproject', $_GET['idproject'])
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editDetailData">Edit</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteDetailData">Delete</a>';
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('project.index');  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDetailProjectRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDetailProjectRequest $request)
    {
        $vtanggal = explode("-", $request->tanggal);
        $tanggal = $vtanggal[2]."-".$vtanggal[1]."-".$vtanggal[0];

        $post = DetailProject::create(
        [
            'idproject' => $request->idproject,
            'nama' => $request->pekerjaan, 
            'keterangan' => $request->keterangan, 
            'qty' => $request->qty, 
            'idsatuan' => $request->satuan, 
            'harga' => str_replace(".", "", $request->harga),
            'amount' => str_replace(".", "", $request->amount),
            'tanggal' => $tanggal, 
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
     * @param  \App\Models\DetailProject  $detailProject
     * @return \Illuminate\Http\Response
     */
    public function show(DetailProject $detailProject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DetailProject  $detailProject
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = DetailProject::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDetailProjectRequest  $request
     * @param  \App\Models\DetailProject  $detailProject
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDetailProjectRequest $request)
    {
        $vtanggal = explode("-", $request->tanggal);
        $tanggal = $vtanggal[2]."-".$vtanggal[1]."-".$vtanggal[0];
        
        $post = DetailProject::where('id', $request->id)->update(
        [
            'idproject' => $request->idproject,
            'nama' => $request->pekerjaan, 
            'keterangan' => $request->keterangan, 
            'qty' => $request->qty, 
            'idsatuan' => $request->satuan, 
            'harga' => str_replace(".", "", $request->harga),
            'amount' => str_replace(".", "", $request->amount),
            'tanggal' => $tanggal, 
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
     * @param  \App\Models\DetailProject  $detailProject
     * @return \Illuminate\Http\Response
     */
    public function destroy(DetailProject $detailProject)
    {
        $post = KotakMasuk::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
