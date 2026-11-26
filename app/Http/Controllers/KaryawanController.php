<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKaryawanRequest;
use App\Http\Requests\UpdateKaryawanRequest;
use App\Models\Karyawan;
use App\Models\User;
use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DataTables;
use Session;
use DB;

class KaryawanController extends Controller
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
            $data = Karyawan::get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                    $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                    $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                    $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Reset Password" data-target="#modal-xl" class="btn btn-info btn-sm mt-1 resetData">Reset Password</a>';
                    
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('karyawan.index');  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('karyawan.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreKaryawanRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreKaryawanRequest $request)
    {
        DB::beginTransaction();

        $post = Karyawan::create(
        [
            'nik' => $request->nik,
            'nama' => $request->nama, 
            'jenis_kelamin' => $request->jenis_kelamin, 
            'no_hp' => $request->no_hp, 
            'email' => $request->email, 
            'jabatan' => $request->jabatan,
        ]);

        if($post){
            $prosesuser = User::create([
                'name' => $request->nama,
                'username' => $request->nik,
                'email' => $request->email,
                'password' => Hash::make($request->nik),
                'idkaryawan' => $post->id,
                'role' => $request->jabatan,
            ]);
                

            if($prosesuser){
                DB::commit();
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }

        }else{
            DB::rollback();
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Karyawan  $karyawan
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Karyawan::with('user')
            ->where('id', $id)
            ->get();

        return view('karyawan.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Karyawan  $karyawan
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Karyawan::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateKaryawanRequest  $request
     * @param  \App\Models\Karyawan  $karyawan
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateKaryawanRequest $request)
    {
        DB::beginTransaction();

        $post = Karyawan::where('id', $request->id)->update([
            'nama' => $request->nama, 
            'jenis_kelamin' => $request->jenis_kelamin, 
            'no_hp' => $request->no_hp, 
            'email' => $request->email, 
            'jabatan' => $request->jabatan, 
        ]);

        if($post){
            $prosesuser = User::where('idkaryawan', $request->id)
                ->update([
                    'name' => $request->nama,
                    'email' => $request->email,
                    'role' => $request->jabatan,
                ]);
                
            if($prosesuser){
                DB::commit();
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }

        }else{
            DB::rollback();
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Karyawan  $karyawan
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Karyawan::find($id)->delete();

        if($post){
            User::where('idkaryawan', $id)
                ->delete();
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }

    public function resetpassword($id)
    {       
        $datauser = User::where('idkaryawan', $id)
            ->first();

        $post = User::where('idkaryawan', $id)
            ->update([
                'password' => Hash::make($datauser->username),
            ]);

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Password berhasil di reset']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Password gagal di reset']);
        }
    }
}
