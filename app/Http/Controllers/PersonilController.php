<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePersonilRequest;
use App\Http\Requests\UpdatePersonilRequest;
use App\Models\Personil;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class PersonilController extends Controller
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
        $data = Personil::
                where('id', "!=", '41')
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->get();

        if($request->ajax()){
            

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                    $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                    $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                    $btn = $btn.' <a href="javascript:void(0)" data-toggle="static" data-id="'.$row->id.'" data-original-title="Reset" data-target="#modal-xl" class="btn btn-info btn-sm resetData">Buat/Reset User</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $totalfilm = 0;
        foreach ($data as $vdata) {
            $totalfilm += $vdata->reshoot;
        }
        
        return view('personil.index')
            ->with('jumlahfilmgagal', round($totalfilm,0));    
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('personil.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StorePersonilRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePersonilRequest $request)
    {
        $post = Personil::create(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'nama' => $request->nama,
            'nohp' => $request->nohp,
            'saldo_film_pendek' => $request->saldo_film_pendek,
            'saldo_film_panjang' => $request->saldo_film_panjang,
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
     * @param  \App\Models\Personil  $personil
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Personil::
            where('id', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        return view('personil.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Personil  $personil
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Personil::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdatePersonilRequest  $request
     * @param  \App\Models\Personil  $personil
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePersonilRequest $request)
    {
        $post = Personil::where('id', $request->id)->update(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'nama' => $request->nama,
            'nohp' => $request->nohp,
            'saldo_film_pendek' => $request->saldo_film_pendek,
            'saldo_film_panjang' => $request->saldo_film_panjang,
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
     * @param  \App\Models\Personil  $personil
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Personil::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }

    public function reset($id)
    {
        $datapersonil = Personil::where('id', $id)
            ->first();

        $datauser = User::where('idpersonil', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->first();

        if(empty($datauser)){
            $post = User::create([
                'name' => $datapersonil->nama,
                'username' => $datapersonil->nohp,
                'email' => $datapersonil->nohp,
                'password' => Hash::make($datapersonil->nohp),
                'idpersonil' => $datapersonil->id,
                'role' => "Teknisi"
            ]);
            
        }else{
            $post = User::
                where('idpersonil', $id)
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->where('role', 'Teknisi')
                // ->where('idperusahaan', Session::get('idperusahaan'))
                ->update([
                    'username' => $datapersonil->nohp,
                    'email' => $datapersonil->nohp,
                    'password' => Hash::make($datapersonil->nohp),
                    
                ]);
        }

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di reset, silahkan login dengan password No. HP']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di reset']);
        }

        return response()->json($data);
    }
}
