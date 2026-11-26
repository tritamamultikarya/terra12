<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePegawaiRequest;
use App\Http\Requests\UpdatePegawaiRequest;
use App\Models\Pegawai;
use App\Models\User;
use App\Models\Agama;
use App\Models\TipePekerja;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\Hash;
use Session;

class PegawaiController extends Controller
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
            $data = Pegawai::join('tipe_pekerjas', 'pegawais.idtipepekerja', '=', 'tipe_pekerjas.id')
                ->join('agamas', 'pegawais.idagama', '=', 'agamas.id')
                ->where('pegawais.idperusahaan', Session::get('idperusahaan'))
                ->get(['pegawais.*', 'tipe_pekerjas.nama_tipe', 'agamas.nama_agama']);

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
        
        return view('pegawai.index');    
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $dataagama = Agama::get()->pluck('nama_agama','id');
        return view('pegawai.form')->with('dataagama', $dataagama);  
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StorePegawaiRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePegawaiRequest $request)
    {
        if(!empty($request->foto)){
            $namefoto = $request->file('foto')->getClientOriginalName();

            $customMessages = [
                'required' => ':attribute masih kosong.',
            ];

            $validator = \Validator::make($request->all(), [
                'nik' => 'required',
                'nama' => 'required',
                'jenis_kelamin' => 'required',
                'alamat' => 'required',
                'tanggal_lahir' => 'required',
                'foto' => 'required|image|mimes:jpg,png,jpeg,gif|max:2048',
                'tanggal_masuk' => 'required',
                'agama' => 'required',
            ], $customMessages);
            
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
            }

            $vtanggal = explode("-", $request->tanggal_lahir);
            $tanggal = $vtanggal[2]."-".$vtanggal[1]."-".$vtanggal[0];

            $vtanggalmasuk = explode("-", $request->tanggal_masuk);
            $tanggalmasuk = $vtanggalmasuk[2]."-".$vtanggalmasuk[1]."-".$vtanggalmasuk[0];
    
            $post = Pegawai::create([
                'idperusahaan' => Session::get('idperusahaan'),
                'nik' => $request->nik, 
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
                'tanggal_lahir' => $tanggal,
                'foto' => $namefoto,
                'idtipepekerja' => '1',
                'tanggal_masuk' => $tanggalmasuk,
                'idagama' => $request->agama,
            ]);
        }else{
            $validator = \Validator::make($request->all(), [
                'nik' => 'required',
                'nama' => 'required',
                'jenis_kelamin' => 'required',
                'alamat' => 'required',
                'tanggal_lahir' => 'required',
                'tanggal_masuk' => 'required',
                'agama' => 'required',
            ]);
            
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
            }
    
            $post = Pegawai::create([
                'idperusahaan' => Session::get('idperusahaan'),
                'nik' => $request->nik, 
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
                'tanggal_lahir' => $tanggal,
                'idtipepekerja' => '1',
                'tanggal_masuk' => $tanggalmasuk,
                'idagama' => $request->agama,
            ]);
        }
        
        if($post){
            if(!empty($request->foto)){
                $request->foto->move(public_path('images'), $namefoto);
            }
            
            User::create([
                'name' => $request->nama,
                'email' => $request->nik,
                'password' => Hash::make($request->nik),
                'idpegawai' => $post->id,
                'idperusahaan' => Session::get('idperusahaan'),
                'role' => 'Pegawai',
            ]);

            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pegawai  $pegawai
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Pegawai::join('tipe_pekerjas', 'pegawais.idtipepekerja', '=', 'tipe_pekerjas.id')
            ->join('agamas', 'pegawais.idagama', '=', 'agamas.id')
            ->where('pegawais.idperusahaan', Session::get('idperusahaan'))
            ->where('pegawais.id', $id)
            ->get(['pegawais.*', 'tipe_pekerjas.nama_tipe', 'agamas.nama_agama']);

        // print_r($data);
        return view('pegawai.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pegawai  $pegawai
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Pegawai::find($id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdatePegawaiRequest  $request
     * @param  \App\Models\Pegawai  $pegawai
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePegawaiRequest $request, Pegawai $pegawai)
    {
        $vtanggal = explode("-", $request->tanggal_lahir);
        $tanggal = $vtanggal[2]."-".$vtanggal[1]."-".$vtanggal[0];

        $vtanggalmasuk = explode("-", $request->tanggal_masuk);
        $tanggalmasuk = $vtanggalmasuk[2]."-".$vtanggalmasuk[1]."-".$vtanggalmasuk[0];

        if(!empty($request->foto)){
            $namefoto = $request->file('foto')->getClientOriginalName();

            $customMessages = [
                'required' => ':attribute masih kosong.',
            ];

            $validator = \Validator::make($request->all(), [
                'nik' => 'required',
                'nama' => 'required',
                'jenis_kelamin' => 'required',
                'alamat' => 'required',
                'tanggal_lahir' => 'required',
                'foto' => 'required|image|mimes:jpg,png,jpeg,gif|max:2048',
                'tanggal_masuk' => 'required',
                'agama' => 'required',
            ], $customMessages);
            
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
            }
    
            $post = Pegawai::where('id', $request->id)->update([
                'idperusahaan' => Session::get('idperusahaan'),
                'nik' => $request->nik, 
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
                'tanggal_lahir' => $tanggal,
                'foto' => $namefoto,
                'idtipepekerja' => '1',
                'tanggal_masuk' => $tanggalmasuk,
                'idagama' => $request->agama,
            ]);
        }else{
            $validator = \Validator::make($request->all(), [
                'nik' => 'required',
                'nama' => 'required',
                'jenis_kelamin' => 'required',
                'alamat' => 'required',
                'tanggal_lahir' => 'required',
                'tanggal_masuk' => 'required',
                'agama' => 'required',
            ]);
            
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
            }
    
            $post = Pegawai::where('id', $request->id)->update([
                'idperusahaan' => Session::get('idperusahaan'),
                'nik' => $request->nik, 
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
                'tanggal_lahir' => $tanggal,
                'idtipepekerja' => '1',
                'tanggal_masuk' => $tanggalmasuk,
                'idagama' => $request->agama,
            ]);
        }
        
        if($post){
            if(!empty($request->foto)){
                $request->foto->move(public_path('images'), $namefoto);
            }

            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pegawai  $pegawai
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Pegawai::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
