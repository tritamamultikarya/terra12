<?php

namespace App\Http\Controllers;

use App\Models\Penjadwalan;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Personil;
use App\Models\DetailPenjadwalan;
use App\Models\InformasiJadwal;
use App\Models\Pekerjaan;
use App\Models\DaerahProject;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use DataTables;
use Session;
use DB;

class PenjadwalanController extends Controller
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
            $data = Penjadwalan::where('idperusahaan', Session::get('idperusahaan'))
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

        $dataclient = Client::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_perusahaan','id');

        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        $datapekerjaan = Pekerjaan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_pekerjaan','id');

        $datadaerahproject = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_daerah','id');
        
        return view('penjadwalan.index')
            ->with(compact('dataclient'))
            ->with(compact('datapersonil'))
            ->with(compact('datapekerjaan'))
            ->with(compact('datadaerahproject'));    
    }

    public function datatrackingpekerjaan(Request $request)
    {
        if($request->ajax()){
            // $query = DetailPenjadwalan::
            //     with('client')
            //     ->with('personil')
            //     ->with('daerahproject')
            //     ->where('idperusahaan', Session::get('idperusahaan'));

            //     $tglawal = $request->tanggalawal;
            //     $tglakhir = $request->tanggalakhir;
            //     $query->whereDate('tanggal', '>=', $this->converttanggal($tglawal));
            //     $query->whereDate('tanggal', '<=', $this->converttanggal($tglawal));
                
            //     $data = $query
            //         ->orderBy('tanggal', 'desc')
            //         ->get();
            $tglawal = $request->tanggalawal;
            $query = Personil::
                // with(['detailpenjadwalan' => function($q) use ($tglawal){
                //     $q->whereDate('detail_penjadwalans.tanggal', '>=', $this->converttanggal($tglawal))
                //     ->whereDate('detail_penjadwalans.tanggal', '<=', $this->converttanggal($tglawal));
                // }])
                // ->with('detailpenjadwalan.client')
                // ->with('detailpenjadwalan.daerahproject');
                selectRaw('
                    personils.nama, 
                    ifnull(detail_penjadwalans.id, 99999999999) as id,
                    detail_penjadwalans.waktu,
                    detail_penjadwalans.keterangan,
                    detail_penjadwalans.tanggal,
                    clients.nama_perusahaan,
                    daerah_projects.nama_daerah
                '
                )
                ->LeftJoin('detail_penjadwalans', function($join) use ($tglawal){
                    $join->on('personils.id', '=', 'detail_penjadwalans.idpersonil')
                        ->whereDate('detail_penjadwalans.tanggal', '>=', $this->converttanggal($tglawal))
                        ->whereDate('detail_penjadwalans.tanggal', '<=', $this->converttanggal($tglawal))
                        ->where('detail_penjadwalans.idperusahaan', Session::get('idperusahaan'));
                })
                ->leftJoin('clients', 'clients.id', '=', 'detail_penjadwalans.idclient')
                ->LeftJoin('daerah_projects', 'daerah_projects.id', '=', 'detail_penjadwalans.iddaerahproject');
                
                
                // $tglakhir = $request->tanggalakhir;
                
                $data = $query
                    ->orderBy('detail_penjadwalans.id', 'desc')
                    ->get();
                    // ->toArray();

            // print_r($data);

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

        // $dataclient = Client::
        //     where('idperusahaan', Session::get('idperusahaan'))
        //     ->get()
        //     ->pluck('nama_perusahaan','id');

        // $datapersonil = Personil::
        //     where('idperusahaan', Session::get('idperusahaan'))
        //     ->get()
        //     ->pluck('nama','id');

        // $datapekerjaan = Pekerjaan::
        //     where('idperusahaan', Session::get('idperusahaan'))
        //     ->get()
        //     ->pluck('nama_pekerjaan','id');

        // $datadaerahproject = DaerahProject::
        //     where('idperusahaan', Session::get('idperusahaan'))
        //     ->get()
        //     ->pluck('nama_daerah','id');
        
        return view('penjadwalan.detail_pekerjaan');
            // ->with(compact('dataclient'))
            // ->with(compact('datapersonil'))
            // ->with(compact('datapekerjaan'))
            // ->with(compact('datadaerahproject'));    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dataclient = Client::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_perusahaan','id');

        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        $datapekerjaan = Pekerjaan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_pekerjaan','id');

        $datadaerahproject = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_daerah','id');

        return view('penjadwalan.form')
            ->with(compact('dataclient'))
            ->with(compact('datapersonil'))
            ->with(compact('datapekerjaan'))
            ->with(compact('datadaerahproject'));
    }

    public function formutama()
    {
        $dataclient = Client::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_perusahaan','id');

        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        $datapekerjaan = Pekerjaan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_pekerjaan','id');

        $datadaerahproject = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_daerah','id');

        return view('penjadwalan.form_utama')
            ->with(compact('dataclient'))
            ->with(compact('datapersonil'))
            ->with(compact('datapekerjaan'))
            ->with(compact('datadaerahproject'));
    }

    public function formdaftarpersonil(Request $request)
    {
        // $tglawal = $request->tanggalawal;
        // $query = Personil::
        //     selectRaw('
        //         personils.nama, 
        //         ifnull(detail_penjadwalans.id, 99999999999) as id,
        //         detail_penjadwalans.waktu,
        //         detail_penjadwalans.keterangan,
        //         detail_penjadwalans.tanggal,
        //         clients.nama_perusahaan,
        //         daerah_projects.nama_daerah
        //     '
        //     )
        //     ->LeftJoin('detail_penjadwalans', function($join) use ($tglawal){
        //         $join->on('personils.id', '=', 'detail_penjadwalans.idpersonil')
        //             ->whereDate('detail_penjadwalans.tanggal', '>=', $this->converttanggal($tglawal))
        //             ->whereDate('detail_penjadwalans.tanggal', '<=', $this->converttanggal($tglawal))
        //             ->where('detail_penjadwalans.idperusahaan', Session::get('idperusahaan'));
        //     })
        //     ->leftJoin('clients', 'clients.id', '=', 'detail_penjadwalans.idclient')
        //     ->LeftJoin('daerah_projects', 'daerah_projects.id', '=', 'detail_penjadwalans.iddaerahproject');
            
        // $data = $query
        //     ->orderBy('detail_penjadwalans.id', 'desc')
        //     ->get();

        return view('penjadwalan.form_daftar_personil');
    }

    public function updatejadwal()
    {
        $dataclient = Client::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_perusahaan','id');

        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        $datapekerjaan = Pekerjaan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_pekerjaan','id');

         $datadaerahproject = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_daerah','id');
        
        return view('penjadwalan.form_update')
            ->with(compact('dataclient'))
            ->with(compact('datapersonil'))
            ->with(compact('datapekerjaan'))
            ->with(compact('datadaerahproject'));    
    }

    public function updatemultiple()
    {
        $dataclient = Client::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_perusahaan','id');

        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        $datapekerjaan = Pekerjaan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_pekerjaan','id');

         $datadaerahproject = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_daerah','id');
        
        return view('penjadwalan.form_multiple')
            ->with(compact('dataclient'))
            ->with(compact('datapersonil'))
            ->with(compact('datapekerjaan'))
            ->with(compact('datadaerahproject'));    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // print($this->formatwa(15));
        // die;

        DB::beginTransaction();

        $messages = [
            'required' => ':attribute masih kosong.',
        ];

        $attributes = [
            // 'header_label' => 'Pembuka',
            'stanggal' => 'Tanggal',
            'sclient.*' => 'Client',
            'sdaerahproject.*' => 'Daerah Project',
            'personil.*' => 'Personil',
            'pekerjaan.*' => 'Pekerjaan',
            'waktu' => 'Waktu',
            // 'header_footer' => 'Penutup',
        ];

        $validator = \Validator::make($request->all(), [
            'stanggal' => 'required|string',
            'sclient.*' => 'required|string',
            'sdaerahproject.*' => 'required|string',
            'personil.*' => 'required|string',
        ],$messages, $attributes);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); // Return errors as JSON
        }

        // print_r($request->all());
        // die();

        $postpenjadwalan = Penjadwalan::create(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'label_header' => "test", 
                'revisi' => 0, 
                'label_footer' => "test", 
                'tanggal' => $this->converttanggal($request->stanggal),
            ]);

        if($postpenjadwalan){
            for ($i=0; $i < count($request->arrval); $i++) {
                $detailpenjadwalan [] = [
                    'idperusahaan' => Session::get('idperusahaan'),
                    'idpenjadwalan' => $postpenjadwalan->id,
                    'idclient' => $request->client[$request->arrval[$i]],
                    'iddaerahproject' => $request->daerahproject[$request->arrval[$i]],
                    'idpersonil' => $request->personil[$request->arrval[$i]],
                    'idpekerjaan' => $request->pekerjaan[$request->arrval[$i]],
                    'waktu' => $request->waktu[$request->arrval[$i]],
                    'keterangan' => $request->keterangan[$request->arrval[$i]],
                    'tanggal' => $this->converttanggal($request->stanggal),
                ];

            }

            $post = DetailPenjadwalan::insert($detailpenjadwalan);

            $pesankewa = $this->formatwa($postpenjadwalan->id);

            // print_r($pesankewa);

             $postwa = Http::post("https://wapisender.id/api/message/send", [
                'api_key' => "tlsJMfglbWFelbdXLjUBx8fN9rw6MXWam9FImz2JNpb7RvFh49SOfxtyqnBO",
                'device_key' => 'WAPI-MRZSYW',
                'group' => '628989947251-1555941132@g.us',
                //  'group' => '120363425949616646@g.us',
                // 'group_id' => 'BRGOYY',
                'message' => $pesankewa
            ]);

            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan', 'data' => $postwa]);

            // $postwa = Http::post("https://wapisender.id/api/v5/message/text", [
            //         'api_key' => "9CF78301-6187-42F6-9F11-8750E3478896",
            //         'device_key' => 'YXPCXL',
            //         // 'group_id' => 'BRGOYY',
            //         'group_id' => 'TICOUV',
            //         'message' => $pesankewa
            //     ]);
            die;

            if($post){
                $distinct = $this->unique_multidim_array2($detailpenjadwalan, ['idclient', 'idpekerjaan']);
                $dataproject = array();

                for ($i=0; $i < count($distinct); $i++) { 
                    $dataproject [] = [
                        'idperusahaan' => Session::get('idperusahaan'),
                        'idclient' => $distinct[$i]['idclient'], 
                        'idpenjadwalan' => $postpenjadwalan->id,
                        'idlokasi' => $distinct[$i]['iddaerahproject'],
                        'no_po' => null,
                        'pekerjaan' => Pekerjaan::find($distinct[$i]['idpekerjaan'])->nama_pekerjaan,
                        'rentang_waktu_awal' => $this->converttanggal($request->stanggal),
                        'rentang_waktu_akhir' => $this->converttanggal($request->stanggal),
                        // 'nominal' => str_replace(".", "", $request->nominal),
                        'pic' => null,
                        'no_telp_pic' => null,
                        'status' => "sedang berlangsung",
                        'keterangan' => null,
                        'iduser' => Session::get('iduser')
                    ];

                    sleep(2);
                }

                Project::insert($dataproject);

                DB::commit();
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan', 'data' => $postwa]);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        }else{
            DB::rollback();
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }

        // print_r($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data = Penjadwalan::
            where('idperusahaan', Session::get('idperusahaan'))
                ->where('id', $id)
                ->with('detailpenjadwalan.personil')
                ->with('detailpenjadwalan.client')
                ->first()->toArray();

        $dataclient = DetailPenjadwalan::
            with('client')
            ->with('daerahproject')
            // join('daerah_projects', 'daerah_projects.id', '=', 'detail_penjadwalans.iddaerahproject')
            ->select('idclient', 'waktu', 'keterangan', 'iddaerahproject')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('idpenjadwalan', $id)
            ->distinct()
            ->get()
            ->toArray();

        $datapersonil = DetailPenjadwalan::
            with('pekerjaan')
            ->with('personil')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('idpenjadwalan', $id)
            ->get()->toArray();
        
        return view('penjadwalan.show')
            ->with('data', $data)
            ->with('dataclient', $dataclient)
            ->with('datapersonil', $datapersonil);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = Penjadwalan::
            where('idperusahaan', Session::get('idperusahaan'))
                ->where('id', $id)
                // ->with('detailpenjadwalan.personil')
                // ->with('detailpenjadwalan.client')
                ->first();

        $dataclient = DetailPenjadwalan::
            with('client')
            ->with('daerahproject')
            ->select('idclient', 'waktu', 'keterangan', 'iddaerahproject')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('idpenjadwalan', $id)
            ->distinct()
            ->get();

        $datapersonil = DetailPenjadwalan::
            with('pekerjaan')
            ->with('personil')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('idpenjadwalan', $id)
            ->get();

        return response()->json([
            'data' => $data,
            'dataclient' => $dataclient,
            'datapersonil' => $datapersonil
        ]);
    }

    public function datapersonil(Request $request){
        $tglawal = $request->tanggalawal;
        $query = Personil::
            selectRaw('
                personils.nama, 
                ifnull(detail_penjadwalans.id, 99999999999) as id,
                detail_penjadwalans.waktu,
                detail_penjadwalans.keterangan,
                detail_penjadwalans.tanggal,
                clients.nama_perusahaan,
                daerah_projects.nama_daerah
            '
            )
            ->LeftJoin('detail_penjadwalans', function($join) use ($tglawal){
                $join->on('personils.id', '=', 'detail_penjadwalans.idpersonil')
                    ->whereDate('detail_penjadwalans.tanggal', '>=', $this->converttanggal($tglawal))
                    ->whereDate('detail_penjadwalans.tanggal', '<=', $this->converttanggal($tglawal))
                    ->where('detail_penjadwalans.idperusahaan', Session::get('idperusahaan'));
            })
            ->leftJoin('clients', 'clients.id', '=', 'detail_penjadwalans.idclient')
            ->LeftJoin('daerah_projects', 'daerah_projects.id', '=', 'detail_penjadwalans.iddaerahproject');
            
        $data = $query
            ->orderBy('detail_penjadwalans.id', 'desc')
            ->get();

        return response()->json([
            'data' => $data,
        ]);

    }

    public function edittanggal($tanggal)
    {
        // $yesterday = Carbon::yesterday();
        $data = Penjadwalan::
            where('idperusahaan', Session::get('idperusahaan'))
                ->whereDate('tanggal', $this->converttanggal($tanggal))
                // ->where('tanggal', $this->converttanggal($tanggal))
                // ->with('detailpenjadwalan.personil')
                // ->with('detailpenjadwalan.client')
                ->first();

        // print_r($data);
        // die();

        $dataclient = DetailPenjadwalan::
            with('client')
            ->with('daerahproject')
            ->select('idclient', 'waktu', 'keterangan', 'iddaerahproject')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('idpenjadwalan', $data->id)
            ->distinct()
            ->get();

        $datapersonil = DetailPenjadwalan::
            with('pekerjaan')
            ->with('personil')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('idpenjadwalan', $data->id)
            ->get();

        return response()->json([
            'data' => $data,
            'dataclient' => $dataclient,
            'datapersonil' => $datapersonil
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        DB::beginTransaction();

        $messages = [
            'required' => ':attribute masih kosong.',
        ];

        $attributes = [
            // 'header_label' => 'Pembuka',
            'stanggal' => 'Tanggal',
            'sclient.*' => 'Client',
            'sdaerahproject.*' => 'Daerah Project',
            'personil.*' => 'Personil',
            'pekerjaan.*' => 'Pekerjaan',
            'waktu' => 'Waktu',
            // 'header_footer' => 'Penutup',
        ];

        $validator = \Validator::make($request->all(), [
            'stanggal' => 'required|string',
            'sclient.*' => 'required|string',
            'sdaerahproject.*' => 'required|string',
            'personil.*' => 'required|string',
        ],$messages, $attributes);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); // Return errors as JSON
        }

        // print_r($request->all());
        // die();

        $postpenjadwalan = Penjadwalan::where('id', $request->id)->update(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'label_header' => "test", 
                'revisi' => DB::Raw('revisi + 1'), 
                'label_footer' => "test", 
                'tanggal' => $this->converttanggal($request->stanggal),
            ]);

        DetailPenjadwalan::where('idpenjadwalan', $request->id)->delete();
        Project::where('idpenjadwalan', $request->id)->delete();

        if($postpenjadwalan){
            for ($i=0; $i < count($request->arrval); $i++) {
                $detailpenjadwalan [] = [
                    'idperusahaan' => Session::get('idperusahaan'),
                    'idpenjadwalan' => $request->id,
                    'idclient' => $request->client[$request->arrval[$i]],
                    'iddaerahproject' => $request->daerahproject[$request->arrval[$i]],
                    'idpersonil' => $request->personil[$request->arrval[$i]],
                    'idpekerjaan' => $request->pekerjaan[$request->arrval[$i]],
                    'waktu' => $request->waktu[$request->arrval[$i]],
                    'keterangan' => $request->keterangan[$request->arrval[$i]],
                    'tanggal' => $this->converttanggal($request->stanggal),
                    // 'tanggal' => $this->converttanggal($request->tanggal[$request->arrval[$i]]),
                ];
            }

            $post = DetailPenjadwalan::insert($detailpenjadwalan);
            $postwa = null;
            $pesankewa = $this->formatwa($request->id, "perubahan");

            $postwa = Http::post("https://wapisender.id/api/message/send", [
                'api_key' => "tlsJMfglbWFelbdXLjUBx8fN9rw6MXWam9FImz2JNpb7RvFh49SOfxtyqnBO",
                'device_key' => 'WAPI-MRZSYW',
                'group' => '628989947251-1555941132@g.us',
                // 'group' => '120363425949616646@g.us',
                // 'group_id' => 'BRGOYY',
                'message' => $pesankewa
            ]);

            // $postwa = Http::post("https://wapisender.id/api/v5/message/text", [
            //         'api_key' => "9CF78301-6187-42F6-9F11-8750E3478896",
            //         'device_key' => 'YXPCXL',
            //         // 'group_id' => 'BRGOYY',
            //         'group_id' => 'TICOUV',
            //         'message' => $pesankewa
            //     ]);

            if($post){
                // $distinct = $this->unique_multidim_array2($detailpenjadwalan, ['idclient', 'idpekerjaan']);
                // $dataproject = array();

                // for ($i=0; $i < count($distinct); $i++) { 
                //     $dataproject [] = [
                //         'idperusahaan' => Session::get('idperusahaan'),
                //         'idclient' => $distinct[$i]['idclient'], 
                //         'idpenjadwalan' => $request->id,
                //         'idlokasi' => $distinct[$i]['iddaerahproject'],
                //         'no_po' => null,
                //         'pekerjaan' => Pekerjaan::find($distinct[$i]['idpekerjaan'])->nama_pekerjaan,
                //         'rentang_waktu_awal' => $this->converttanggal($request->stanggal),
                //         'rentang_waktu_akhir' => $this->converttanggal($request->stanggal),
                //         // 'nominal' => str_replace(".", "", $request->nominal),
                //         'pic' => null,
                //         'no_telp_pic' => null,
                //         'status' => "sedang berlangsung",
                //         'keterangan' => null,
                //         'iduser' => Session::get('iduser')
                //     ];

                //     sleep(2);
                // }

                // Project::insert($dataproject);

                DB::commit();
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan', 'data' => $postwa]);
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
     */
    public function destroy($id)
    {
        $post = Penjadwalan::find($id)->delete();

        if($post){
            DetailPenjadwalan::where('idpenjadwalan', $id)->delete();
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }

    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }

    function formatwa($idjawal, $status = null){
        $datainformasi = InformasiJadwal::
            where('idperusahaan', Session::get('idperusahaan'))
            ->first();

        $data = Penjadwalan::
            where('idperusahaan', Session::get('idperusahaan'))
                ->where('id', $idjawal)
                ->with('detailpenjadwalan.personil')
                ->with('detailpenjadwalan.client')
                ->first()->toArray();

        $dataclient = DetailPenjadwalan::
            with('client')
            ->with('daerahproject')
            ->select('idclient', 'waktu', 'keterangan', 'iddaerahproject')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('idpenjadwalan', $idjawal)
            ->distinct()
            ->get()
            ->toArray();

        $datapersonil = DetailPenjadwalan::
            with('pekerjaan')
            ->with('personil')
            // ->with('daerahproject')
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->where('idpenjadwalan', $idjawal)
            ->get();

        // $data['detailpenjadwalan'] = $this->unique_multidim_array($data['detailpenjadwalan'], 'idclient');
        // print_r($dataclient);
        // die;
$pesan = $datainformasi->pembuka."\n\n";

$pesan = $pesan."*Jadwal Aktifitas Pekerjaan*
------------------------------------------
*Tanggal:*  ".date("d/m/Y", strtotime($data['tanggal']))."
*Rev:* ".$data['revisi']."";
if(!empty($status)){
    $pesan = $pesan."\n*Status:* Perubahan";
}
$pesan = $pesan."\n\n";

// $datapenjadwalan = $this->unique_multidim_array($data['detailpenjadwalan'], 'idclient');
// $datapersonil = $this->unique_multidim_array($data['detailpenjadwalan'], 'idpersonil');
// print($datapenjadwalan);
// die();

for ($i=0; $i < count($dataclient); $i++) { 
    $pesan = $pesan."------------------------------------------\n";
    if(!empty($dataclient[$i]['client']['nama_perusahaan'])){
            $pesan = $pesan.($i+1)." - *".$dataclient[$i]['client']['nama_perusahaan']."*\n";
    }
    $pesan = $pesan."Lokasi: *".$dataclient[$i]['daerahproject']['nama_daerah']."*\n";
    $pesan = $pesan."Sampai di Lokasi: *".$dataclient[$i]['waktu']."*\n\n";
    
    for ($j=0; $j < count($datapersonil); $j++) { 
        if($datapersonil[$j]['idclient'] == $dataclient[$i]['idclient']){
            if(!empty($datapersonil[$j]['idclient']) && !empty($datapersonil[$j]['idpekerjaan'])){
                $pesan = $pesan."- ".$datapersonil[$j]['personil']['nama']." *(".$datapersonil[$j]['pekerjaan']['nama_pekerjaan'].")*\n";
            }
        }
    }

    $pesan = $pesan."\n*Keterangan*: ".$dataclient[$i]['keterangan']."\n";
    // $pesan = $pesan."------------------------------------------\n";
    $pesan = $pesan."\n";
}

// $datapersonil = $data['personil'];
// for ($i=0; $i < count($datapersonil); $i++) { 
//     $pesan = $pesan."- ".$datapersonil[$i]['personil']['nama']."\n";
// }

// $pesan = $pesan."\n";
$pesan = $pesan.$datainformasi->penutup."\n";

// if(!empty($status)){
//     $pesan = $pesan."\nStatus: Perubahan";
// }

// print_r($pesan);

return $pesan;
    }

    function unique_multidim_array($array, $key) {
        $temp_array = array();
        $key_array = array();

        foreach($array as $val) {
            if (!in_array($val[$key], $key_array)) {
                $key_array[] = $val[$key];
                $temp_array[] = $val;
            }
        }
        return $temp_array;
    }

    function unique_multidim_array2($array, $unique_keys) {
        $unique = [];
        foreach ($array as $item) {
            // Create a unique identifier based on the keys you want to check
            // $hash = $item['idclient'] . '|' . $item['idpekerjaan']; 
            $hash = '';
            foreach($unique_keys as $key){
                $hash = $hash."".$item[$key] . '|';
            }
            
            if (!isset($unique[$hash])) {
                $unique[$hash] = $item;
            }
        }
        $result = array_values($unique);
        return $result;
    }
}
