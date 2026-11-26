<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipePekerjaRequest;
use App\Http\Requests\UpdateTipePekerjaRequest;
use App\Models\TipePekerja;
use Illuminate\Http\Request;
use DataTables;

class TipePekerjaController extends Controller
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
            $data = TipePekerja::get();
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
        
        return view('tipe_pekerja.index');   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('tipe_pekerja.form');  
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreTipePekerjaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTipePekerjaRequest $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'nama_tipe' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $post = TipePekerja::create([
            'nama_tipe' => $request->nama_tipe, 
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
     * @param  \App\Models\TipePekerja  $tipePekerja
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = TipePekerja::where('id', $id)
            ->get();
        return view('tipe_pekerja.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TipePekerja  $tipePekerja
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = TipePekerja::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateTipePekerjaRequest  $request
     * @param  \App\Models\TipePekerja  $tipePekerja
     * @return \Illuminate\Http\Response
     */
    public function update(StoreTipePekerjaRequest $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'nama_tipe' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $post = TipePekerja::where('id', $request->id)->update([
            'nama_tipe' => $request->nama_tipe, 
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
     * @param  \App\Models\TipePekerja  $tipePekerja
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = TipePekerja::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
