<?php

namespace App\Http\Controllers;

use App\Models\Isotop;
use App\Models\DaerahProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DataTables;
use Session;

class IsotopController extends Controller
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
            $data = Isotop::
                where('idperusahaan', Session::get('idperusahaan'))
                ->with('daerahproject')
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
        
        return view('isotop.index');   
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $datadaerah = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_daerah','id');

        return view('isotop.form')
            ->with('datadaerah', $datadaerah);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'kode_isotop' => 'required',
            'no_seri_camera' => 'required',
            'tanggal_awal_isotop' => 'required',
            'currie_awal' => 'required',
            // 'decay_chart' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $post = Isotop::create([
            'idperusahaan' => Session::get('idperusahaan'),
            'kode_isotop' => $request->kode_isotop,
            'no_seri_camera' => $request->no_seri_camera,
            'tanggal_awal_isotop' => $this->converttanggal($request->tanggal_awal_isotop),
            'currie_awal' => $request->currie_awal,
            'iddaerahproject' => $request->lokasi,
            // 'decay_chart' => $request->decay_chart,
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
        $data = Isotop::where('id', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        return view('isotop.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = Isotop::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            'kode_isotop' => 'required',
            'no_seri_camera' => 'required',
            'tanggal_awal_isotop' => 'required',
            'currie_awal' => 'required',
            // 'decay_chart' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        $post = Isotop::where('id', $request->id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->update([
                'idperusahaan' => Session::get('idperusahaan'),
                'kode_isotop' => $request->kode_isotop,
                'no_seri_camera' => $request->no_seri_camera,
                'tanggal_awal_isotop' => $this->converttanggal($request->tanggal_awal_isotop),
                'currie_awal' => $request->currie_awal,
                'iddaerahproject' => $request->lokasi,
                // 'decay_chart' => $request->decay_chart,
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
        $post = Isotop::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }

    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }
}
