<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Requests\UpdateStatusProjectRequest;
use App\Models\Project;
use App\Models\Tracking;
use App\Models\Client;
use App\Models\Personil;
use App\Models\DetailFilmProject;
use App\Models\DetailPersonilProject;
use App\Models\Barang;
use App\Http\Controllers\TrackingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\GoogleDriveService;
use DataTables;
use Session;
use DB;

class ProjectController extends Controller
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
            $query = Project::
                with('clients')
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->whereDate('rentang_waktu_awal', '>=', $this->converttanggal($request->tanggalawal))
                ->whereDate('rentang_waktu_awal', '<=', $this->converttanggal($request->tanggalakhir));

                if(!empty($request->pencarian_status)){
                    $query->where('status', $request->pencarian_status);
                }

            $data = $query->orderBy('status', 'DESC')
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '';
                    if($row->status!="lunas"){
                        $btn = $btn.'<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                    }
                    
                    $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm mt-1 detailData">Detail</a>';
                    
                    if($row->status=="sedang berlangsung" || $row->status=="pending" || $row->status=="dokumen_diproses" || $row->status=="dokumen_complete"){
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-status" class="btn btn-info btn-sm setStatusData mt-1">Set Status</a>';
                    }

                    $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-client="'.$row->clients[0]->nama_perusahaan.'" data-original-title="Detail" data-target="#modal-xl2" class="btn btn-dark btn-sm setFilm mt-1">Film</a>';
                    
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
        $dataperusahaan = Client::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama_perusahaan', 'id');
        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama', 'id');  

        return view('project.form')
            ->with(compact('dataperusahaan'))
            ->with(compact('datapersonil'));
    }

    public function createstatus()
    {
        return view('project.form_status');
    }

    public function createfilm()
    {
        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama', 'id');

        $datafilm = Barang::
            where('idperusahaan', Session::get('idperusahaan'))
            ->whereIn('id', [30, 32, 34, 31, 33, 35])->pluck('nama_barang', 'id');

        $datapersonil2 = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        $datafilmproject = DetailFilmProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->where('idproject', $_POST['idproject'])
            ->get();

        $voption = "<option value=''>Pilih</option>";
        foreach($datapersonil2 as $vdata){
            $voption = $voption."<option value=".$vdata->id.">".$vdata->nama."</option>";
        }

        $totalgagal = 0;
        foreach ($datafilmproject as $vdata) {
            $totalgagal += $vdata->gagal;
        }

        return view('project.form_film')
            ->with(compact('datapersonil'))
            ->with(compact('datafilm'))
            ->with('voption', $voption)
            ->with('totalgagal', $totalgagal);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreProjectRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProjectRequest $request) //GoogleDriveService $googleDrive
    {
        $vtanggalmulai = explode("-", $request->tanggal_mulai);
        $tanggalmulai = $vtanggalmulai[2]."-".$vtanggalmulai[1]."-".$vtanggalmulai[0];

        $vtanggalselesai = explode("-", $request->tanggal_selesai);
        $tanggalselesai = $vtanggalselesai[2]."-".$vtanggalselesai[1]."-".$vtanggalselesai[0];

        // $file = $request->file('file_po');

        // $filename = time().'_'.$file->getClientOriginalName();

        

        $post = Project::create(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'idclient' => $request->client, 
            'no_po' => $request->no_po,
            // 'file_po' => $filename,
            'file_po' => null,
            'pekerjaan' => $request->pekerjaan,
            'rentang_waktu_awal' => $tanggalmulai,
            'rentang_waktu_akhir' => $tanggalselesai,
            // 'nominal' => str_replace(".", "", $request->nominal),
            'pic' => $request->pic,
            'no_telp_pic' => $request->no_telp,
            'status' => "sedang berlangsung",
            'keterangan' => $request->keterangan,
            'iduser' => Session::get('iduser')
        ]);

        if($post){
           

            // $result = $googleDrive->upload($file);
            // Storage::disk('google')->put(
            //     'TERRA/PO/'.$filename,
            //     file_get_contents($file)
            // );

            TrackingController::store(Session::get('iduser'), $post->id, "sedang berlangsung", "");
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);

        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    public function storefilm(Request $request)
    {
        DB::beginTransaction();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($request->all(), [
            // 'ambil_film_dari' => 'required',
            'jenis_film' => 'required',
            'ambil_film' => 'required',
            'produksi_film' => 'required',
            'sisa_film' => 'required',
            'tanggal' => 'required'
            
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        }

        // if(str_replace(".", "", $request->produksi_film) > str_replace(".", "", $request->ambil_film)){
        //     return response()->json(['success'=>false, 'pesan'=>'Produksi film pendek tidak lebih besar dari pengambilan']);
        // }

        // $datafilmpersonil = Personil::where('id', $request->ambil_film_dari)->first();

        // $tipefilm = "";

        // if($request->jenis_film==30 || $request->jenis_film==32 || $request->jenis_film==34){
        //     $tipefilm = "4x10";
        //     if($datafilmpersonil->saldo_film_pendek < $request->ambil_film){
        //         return response()->json(['success'=>false, 'pesan'=>'Stok Film Pendek '.$datafilmpersonil->nama.' tidak mencukupi, sisa stok: '.$datafilmpersonil->saldo_film_pendek]);
        //     }
        // }

        // if($request->jenis_film==31 || $request->jenis_film==33 || $request->jenis_film==35){
        //     $tipefilm = "4x15";
        //     if($datafilmpersonil->saldo_film_panjang < $request->ambil_film){
        //         return response()->json(['success'=>false, 'pesan'=>'Stok Film Panjang '.$datafilmpersonil->nama.' tidak mencukupi, sisa stok: '.$datafilmpersonil->saldo_film_panjang]);
        //     }
        // }
        
        // if($request->ambil_film_dari==41){
        //     $datafilm = Barang::where('id', $request->jenis_film)->first();
        //     if($datafilm->stok < $request->ambil_film){
        //         return response()->json(['success'=>false, 'pesan'=>'Stok '.$datafilm->nama_barang.' tidak mencukupi, sisa stok: '.$datafilm->stok]);
        //     }
        // }   
        

        // if($datafilm->stok >= $request->ambil_film){
            
            // print_r(count($request->personil));

            $post = DetailFilmProject::create([
                // 'idambildari' => $request->ambil_film_dari,
                'idperusahaan' => Session::get('idperusahaan'),
                'idbarang' => $request->jenis_film,
                'idproject' => $request->idproject,
                // 'tipe_film' => $tipefilm,
                // 'idpersonil' => $request->personil,
                'ambil' => str_replace(".", "",$request->ambil_film),
                'produksi' => str_replace(".", "",$request->produksi_film),
                'sisa' => str_replace(".", "",$request->sisa_film),
                'gagal' => str_replace(".", "",$request->gagal_film),
                'keterangan' => "",
                'tanggal' => $this->converttanggal($request->tanggal)
            ]);

            if($post){
                $berhasil = 0;
                $totalreshoot = round(($request->gagal_film / count($request->personil)),1);
                for ($i=0; $i < count($request->personil); $i++) { 
                    $postpersonil = DetailPersonilProject::create([
                        'idperusahaan' => Session::get('idperusahaan'),
                        'idproject' => $request->idproject,
                        'iddetailfilmproject' => $post->id,
                        'idpersonil' => $request->personil[$i]
                    ]);

                    if(!empty($request->gagal_film)){
                        DB::update(DB::raw('update personils set reshoot=ifnull(reshoot,0)+'.$totalreshoot.' where id='.$request->personil[$i]));
                    }
                    
                    if($postpersonil){
                        $berhasil=1;
                    }else{
                        $berhasil=0;
                        break;
                    }
                }

                if($berhasil==1){
                    DB::update(DB::raw('update barangs set stok=stok-'.($request->produksi_film + $request->gagal_film).' where id='.$request->jenis_film));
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
            

            // if($post){
            //     if($request->jenis_film==30 || $request->jenis_film==32 || $request->jenis_film==34){
            //         DB::update(DB::raw('update personils set saldo_film_pendek=saldo_film_pendek-'.$request->ambil_film.' where id='.$request->ambil_film_dari));
            //         DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$request->sisa_film.' where id='.$request->personil));
            //         if($request->ambil_film_dari==41){
            //             DB::update(DB::raw('update barangs set stok=ifnull(stok,0)-'.$request->ambil_film.' where id='.$request->jenis_film));
            //         }
            //     }
                
            //     if($request->jenis_film==31 || $request->jenis_film==33 || $request->jenis_film==35){
            //         DB::update(DB::raw('update personils set saldo_film_panjang=saldo_film_panjang-'.$request->ambil_film.' where id='.$request->ambil_film_dari));
            //         DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$request->sisa_film.' where id='.$request->personil));
            //         if($request->ambil_film_dari==41){
            //             DB::update(DB::raw('update barangs set stok=ifnull(stok,0)-'.$request->ambil_film.' where id='.$request->jenis_film));
            //         }
            //     }
            // }
        // }else{
            
        // }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Project::
            with('clients')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('id', $id)
            ->get();

        return view('project.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Project::find($id);
        return response()->json($data);
    }

    public function editfilm($id){
        $data = DetailFilmProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->where('idproject', $id)
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateProjectRequest  $request
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProjectRequest $request)
    {
        $vtanggalmulai = explode("-", $request->tanggal_mulai);
        $tanggalmulai = $vtanggalmulai[2]."-".$vtanggalmulai[1]."-".$vtanggalmulai[0];

        $vtanggalselesai = explode("-", $request->tanggal_selesai);
        $tanggalselesai = $vtanggalselesai[2]."-".$vtanggalselesai[1]."-".$vtanggalselesai[0];

        $post = Project::where('id', $request->id)->update(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'idclient' => $request->client, 
            'no_po' => $request->no_po,
            'pekerjaan' => $request->pekerjaan,
            'rentang_waktu_awal' => $tanggalmulai,
            'rentang_waktu_akhir' => $tanggalselesai,
            // 'nominal' => str_replace(".", "", $request->nominal),
            'pic' => $request->pic,
            'no_telp_pic' => $request->no_telp,
            'keterangan' => $request->keterangan,
        ]);

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);

        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    public function updatestatus(UpdateStatusProjectRequest $request)
    {
        $post = Project::where('id', $request->idproject)->update(
        [
            'status' => $request->status, 
            'keterangan_status' => $request->keterangan
        ]);

        if($post){
            TrackingController::store(Session::get('iduser'), $request->idproject, $request->status, $request->keterangan);
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);

        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Project::find($id)->delete();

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
