<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use DataTables;
use Session;

class ResetPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if($request->ajax()){
            $data = Pegawai::join('tipe_pekerjas', 'pegawais.idtipepekerja', '=', 'tipe_pekerjas.id')
                ->where('pegawais.idperusahaan', Session::get('idperusahaan'))
                ->get(['pegawais.*', 'tipe_pekerjas.nama_tipe']);
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-info btn-sm resetData">Reset Password</a>';
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('reset_password.index');    
    }

    public function reset($id){
        $data = Pegawai::where('id', $id)->get();
        $post = User::where('idpegawai', $id)
            ->where('role', 'Pegawai')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->update([
                'password' => Hash::make($data[0]->nik),
            ]);

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di reset, silahkan login dengan password NIK karyawan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di reset']);
        }
    }

}
