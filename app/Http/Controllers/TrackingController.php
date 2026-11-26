<?php

namespace App\Http\Controllers;

use App\Models\Tracking;
use App\Models\Invoice;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class TrackingController extends Controller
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
            $query = Invoice::
                // with(['project'=>function($q) use ($request){
                //     $q->where('project.rentang_waktu_awal', '>=', $this->converttanggal($request->tanggalawal));
                //     $q->where('project.rentang_waktu_awal', '<=', $this->converttanggal($request->tanggalakhir));
                // }])
                // with("project.tracking.user")
                // ->whereHas('project', function ($q) use ($request) {
                //     $q->where('projects.rentang_waktu_awal', '>=', $this->converttanggal($request->tanggalawal));
                //     $q->where('projects.rentang_waktu_awal', '<=', $this->converttanggal($request->tanggalakhir));
                // });
                
                selectRaw('
                    invoices.*,
                    projects.id as idprojectp,
                    projects.no_po,
                    projects.client,
                    clients.nama_perusahaan,
                    projects.pekerjaan, 
                    projects.nominal,
                    projects.status,
                    projects.rentang_waktu_awal,
                    projects.rentang_waktu_akhir,
                    datediff(now(), invoices.tanggal_kadaluarsa) as jumlah_hari
                ')
                
                ->rightJoin('projects', 'invoices.idproject', '=', 'projects.id')
                ->join('clients', 'projects.idclient', '=', 'clients.id')
                ->where('projects.idperusahaan', Session::get('idperusahaan'))
                ->whereDate('projects.rentang_waktu_awal', '>=', $this->converttanggal($request->tanggalawal))
                ->whereDate('projects.rentang_waktu_awal', '<=', $this->converttanggal($request->tanggalakhir));

                if($request->pencarian=="telat"){
                    $query->whereRaw("datediff(now(), invoices.tanggal_kadaluarsa) > 0 and projects.status != 'lunas'");
                }

                if($request->pencarian=="belum_bayar"){
                    $query->whereRaw("invoices.tanggal_buat is not null and projects.status != 'lunas'");
                }

                if($request->pencarian=="lunas" || $request->pencarian=="sedang berlangsung" || $request->pencarian=="dokumen_complete"){
                    $query->whereRaw("projects.status = '".$request->pencarian."'");
                }

                // if(!empty($request->pencarian)){
                //     $query->whereRaw("projects.status = '".$request->pencarian."'");
                // }

                // ->with('project')
                $data = $query->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = ' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idprojectp.'" data-client="'.$row->nama_perusahaan.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-sm detailData" style="background-color:black; color:white;">Lacak</a>';
                    
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('tracking.index'); 
    }

    public function datatracking(Request $request)
    {
        if($request->ajax()){
            $data = Tracking::
                with('project')
                ->with('user')
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->where('idproject', $request->idproject)
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                // ->addColumn('action', function($row){
                //     $btn = ' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idproject.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-primary btn-sm detailData">Lacak</a>';
                    
                //     return $btn;
                // })
                // ->rawColumns(['action'])
                ->make(true);
        }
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public static function store($iduser, $idproject, $status, $keterangan)
    {
        Tracking::create([
            'idperusahaan' => Session::get('idperusahaan'),
            'iduser' => $iduser,
            'idproject' => $idproject,
            'status' => $status, 
            'keterangan' => $keterangan, 
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tracking  $tracking
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Tracking::
            where('idproject', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        return view('tracking.show')
            ->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tracking  $tracking
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Tracking::where('idproject', $id)
            ->get();

        return $data;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tracking  $tracking
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tracking $tracking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tracking  $tracking
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tracking $tracking)
    {
        //
    }

    public function laporan(Request $request){
        $query = Invoice::
            // with(['project'=>function($q) use ($request){
            //     $q->where('project.rentang_waktu_awal', '>=', $this->converttanggal($request->tanggalawal));
            //     $q->where('project.rentang_waktu_awal', '<=', $this->converttanggal($request->tanggalakhir));
            // }])
            // with("project.tracking.user")
            // ->whereHas('project', function ($q) use ($request) {
            //     $q->where('projects.rentang_waktu_awal', '>=', $this->converttanggal($request->tanggalawal));
            //     $q->where('projects.rentang_waktu_awal', '<=', $this->converttanggal($request->tanggalakhir));
            // });
            
            selectRaw('
                invoices.*,
                projects.id as idprojectp,
                projects.no_po,
                projects.client,
                clients.nama_perusahaan,
                projects.pekerjaan, 
                projects.nominal,
                projects.status,
                projects.rentang_waktu_awal,
                datediff(now(), invoices.tanggal_kadaluarsa) as jumlah_hari
            ')
            
            ->rightJoin('projects', 'invoices.idproject', '=', 'projects.id')
            ->join('clients', 'projects.idclient', '=', 'clients.id')
            ->where('projects.idperusahaan', Session::get('idperusahaan'))
            ->whereDate('projects.rentang_waktu_awal', '>=', $this->converttanggal($request->tanggalawal))
            ->whereDate('projects.rentang_waktu_awal', '<=', $this->converttanggal($request->tanggalakhir));

            if($request->pencarian=="telat"){
                $query->whereRaw("datediff(now(), invoices.tanggal_kadaluarsa) > 0 and projects.status != 'lunas'");
            }

            if($request->pencarian=="belum_bayar"){
                $query->whereRaw("invoices.tanggal_buat is not null and projects.status != 'lunas'");
            }

            if($request->pencarian=="lunas" || $request->pencarian=="sedang berlangsung" || $request->pencarian=="dokumen_complete"){
                $query->whereRaw("projects.status = '".$request->pencarian."'");
            }

            if($request->pencarian){
            
            }

            // ->with('project')
            $data = $query->get();

        return view('tracking.laporan')
            ->with('data', $data);
    }


    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }
}
