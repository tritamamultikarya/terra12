<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeSheet;
use App\Models\PersonilTimesheet;
use DataTables;
use Session;
use DB;

class LaporanReshootProduksiController extends Controller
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
            $tglawal = $request->tanggalawal;
            $tglakhir = $request->tanggalakhir;

            // $query = TimeSheet::
            //     // with('timesheet.personiltimesheet.personil')
            //     with('client')
            //     ->with('pekerjaan')
            //     ->with('filmpendek')
            //     ->with('filmpanjang')
            //     ->with('personiltimesheet.personil')
            //     ->where('idpekerjaan', 1);

            // // if(!empty($request->tanggalawal)){
                
            //     $query->whereDate('tanggal', '>=', $this->converttanggal($tglawal));
            //     $query->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
            //     // $query->whereHas('timesheet', function ($q) use ($tglawal, $tglakhir) {
            //     //     return $q->whereDate('tanggal', '>=', $this->converttanggal($tglawal))
            //     //     ->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
            //     // });
            // // }

            // $data = $query
            //     ->orderBy('tanggal', 'DESC')
            //     ->get();

            // $datatotal = TimeSheet::
            //     selectRaw(
            //         '
            //         sum(produksi_film_pendek) as total_film_pendek,
            //         sum(produksi_film_panjang) as total_film_panjang
            //         '
            //     )
            //     ->where('idpekerjaan', 1)
            //     ->whereDate('tanggal', '>=', $this->converttanggal($tglawal))
            //     ->whereDate('tanggal', '<=', $this->converttanggal($tglakhir))
            //     ->first();
            $q = "personil_timesheets.idpersonil as id, 
                    personils.nama, 
                    round(sum(personil_timesheets.reshoot_film_pendek), 2) as reshoot_film_pendek,
                    round(sum(personil_timesheets.produksi_film_pendek), 2) as produksi_film_pendek,
                    round(sum(personil_timesheets.reshoot_film_panjang), 2) as reshoot_film_panjang,
                    round(sum(personil_timesheets.produksi_film_panjang), 2) as produksi_film_panjang
                ";

            $query = PersonilTimesheet::
                join('personils', 'personil_timesheets.idpersonil', '=', 'personils.id')
                ->join('time_sheets', 'personil_timesheets.idtimesheet', '=', 'time_sheets.id')
                ->join('clients', 'time_sheets.idclient', '=', 'clients.id')
                ->selectRaw($q)
                ->where('personil_timesheets.idperusahaan', Session::get('idperusahaan'))
                ->whereDate('tanggal', '>=', $this->converttanggal($request->tanggalawal))
                ->whereDate('tanggal', '<=', $this->converttanggal($request->tanggalakhir));

                $data = $query->groupBy('personils.nama', 'personil_timesheets.idpersonil')
                ->get();

            return Datatables::of($data)
                // ->with([
                //     "total_film_pendek" => $datatotal->total_film_pendek,
                //     "total_film_panjang" => $datatotal->total_film_panjang,
                // ])
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        // $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Approval" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Approval</a>';
                        // $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                        $btn = ' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-info btn-sm detailData">Detail</a>';
                        
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        

        return view('laporan_reshoot_produksi.index');   
    }

    public function datareshoot(Request $request)
    {
        if($request->ajax()){

            $data = PersonilTimesheet::
                with('personil')
                
                // ->with('pekerjaan')
                
                ->with('timesheet.client')
                ->with('timesheet.pekerjaan')
                ->join('time_sheets', 'personil_timesheets.idtimesheet', '=', 'time_sheets.id')
                ->where('personil_timesheets.idperusahaan', Session::get('idperusahaan'))
                ->where('personil_timesheets.idpersonil', $request->idpersonil)
                // ->where('time_sheets.status', 'disetujui')
                ->whereDate('tanggal', '>=', $this->converttanggal($request->tanggalawal))
                ->whereDate('tanggal', '<=', $this->converttanggal($request->tanggalakhir))
                ->get();

                // print_r($data);

            return Datatables::of($data)
                ->addIndexColumn()
                // ->addColumn('action', function($row){
                //         $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                //         $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                //         $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                        
                //         return $btn;
                // })
                // ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function laporan(Request $request)
    {
        $q = "personil_timesheets.idpersonil as id, 
            personils.nama, 
            round(sum(personil_timesheets.reshoot_film_pendek), 2) as reshoot_film_pendek,
            round(sum(personil_timesheets.produksi_film_pendek), 2) as produksi_film_pendek,
            round(sum(personil_timesheets.reshoot_film_panjang), 2) as reshoot_film_panjang,
            round(sum(personil_timesheets.produksi_film_panjang), 2) as produksi_film_panjang
        ";

        $query = PersonilTimesheet::
            join('personils', 'personil_timesheets.idpersonil', '=', 'personils.id')
            ->join('time_sheets', 'personil_timesheets.idtimesheet', '=', 'time_sheets.id')
            ->join('clients', 'time_sheets.idclient', '=', 'clients.id')
            ->selectRaw($q)
            ->where('personil_timesheets.idperusahaan', Session::get('idperusahaan'))
            ->whereDate('tanggal', '>=', $this->converttanggal($request->tanggalawal))
            ->whereDate('tanggal', '<=', $this->converttanggal($request->tanggalakhir));

            $data = $query->groupBy('personils.nama', 'personil_timesheets.idpersonil')
            ->get();
            // echo "<pre>";
            // print_r($data);
            // echo "</pre>";
            // die();

        return view('laporan_reshoot_produksi.laporan')->with('data', $data);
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        $data = PersonilTimesheet::
            join('personils', 'idpersonil', '=', 'personils.id')
            ->selectRaw("
                personil_timesheets.idpersonil as id, 
                personils.nama, (select count(1) 
                from personil_timesheets 
                inner join time_sheets on personil_timesheets.idtimesheet = time_sheets.id 
                where personil_timesheets.idpersonil=personils.id 
                and time_sheets.status='disetujui'
                and time_sheets.tanggal >= '".$this->converttanggal($request->tanggalawal)."'
                and time_sheets.tanggal <= '".$this->converttanggal($request->tanggalakhir)."') as jumlah_timesheet
            ")
            ->where('personil_timesheets.idperusahaan', Session::get('idperusahaan'))
            ->where('idpersonil', $request->id)
            ->distinct()
            ->first();

        return view('laporan_reshoot_produksi.show')->with('data', $data);  
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }
}
