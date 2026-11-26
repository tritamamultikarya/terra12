<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNilaiRequest;
use App\Http\Requests\UpdateNilaiRequest;
use App\Models\Nilai;
use Illuminate\Http\Request;
use DataTables;

class NilaiController extends Controller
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
            $data = Nilai::get();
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
        
        return view('nilai.index');   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('nilai.form'); 
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreNilaiRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreNilaiRequest $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
            'numeric' => ':attribute harus angka.',
        ];

        $validator = \Validator::make($request->all(), [
            'label' => 'required',
            'nilai' => 'required|numeric',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $post = Nilai::create([
            'label' => $request->label, 
            'nilai' => $request->nilai, 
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
     * @param  \App\Models\Nilai  $nilai
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Nilai::where('id', $id)
            ->get();
        return view('nilai.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Nilai  $nilai
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Nilai::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateNilaiRequest  $request
     * @param  \App\Models\Nilai  $nilai
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateNilaiRequest $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
            'numeric' => ':attribute harus angka.',
        ];

        $validator = \Validator::make($request->all(), [
            'label' => 'required',
            'nilai' => 'required|numeric',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $post = Nilai::where('id', $request->id)->update([
            'label' => $request->label, 
            'nilai' => $request->nilai, 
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
     * @param  \App\Models\Nilai  $nilai
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Nilai::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
