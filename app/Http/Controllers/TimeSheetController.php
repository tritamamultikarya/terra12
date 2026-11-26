<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeSheet;
use App\Models\PersonilTimesheet;
use App\Models\Personil;
use DataTables;
use Session;
use DB;


class TimeSheetController extends Controller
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
            $query = TimeSheet::
                // with('timesheet.personiltimesheet.personil')
                with('client')
                ->with('pekerjaan')
                ->with('filmpendek')
                ->with('filmpanjang')
                ->where('idperusahaan', Session::get('idperusahaan'));

            // if(!empty($request->tanggalawal)){
                $tglawal = $request->tanggalawal;
                $tglakhir = $request->tanggalakhir;
                $query->whereDate('tanggal', '>=', $this->converttanggal($tglawal));
                $query->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
                // $query->whereHas('timesheet', function ($q) use ($tglawal, $tglakhir) {
                //     return $q->whereDate('tanggal', '>=', $this->converttanggal($tglawal))
                //     ->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
                // });
            // }

            $data = $query
                ->orderBy('tanggal', 'asc')
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        // $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Approval" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Approval</a>';
                        $btn = ' <a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal"  data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-info btn-sm detailData">Detail</a>';
                        
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('timesheet.index');   
    }

    public function dailyreport(Request $request)
    {
        if($request->ajax()){
            $query = TimeSheet::
                // with('timesheet.personiltimesheet.personil')
                with('client')
                ->with('pekerjaan')
                ->with('filmpendek')
                ->with('filmpanjang')
                ->where('idperusahaan', Session::get('idperusahaan'));
                // ->where('idpersonil', $request->idpersonil);

            // if(!empty($request->tanggalawal)){
                $tglawal = $request->tanggalawal;
                $tglakhir = $request->tanggalakhir;
                $query->whereDate('tanggal', '>=', $this->converttanggal($tglawal));
                $query->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
                // $query->whereHas('timesheet', function ($q) use ($tglawal, $tglakhir) {
                //     return $q->whereDate('tanggal', '>=', $this->converttanggal($tglawal))
                //     ->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
                // });
            // }

            $data = $query
                ->orderBy('tanggal', 'asc')
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Approval" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Approval</a>';
                        // $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal"  data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-info btn-sm detailData">Detail</a>';
                        
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('daily_report.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function formedit()
    {
        return view('daily_report.form');
    }

    public function editstatus($id)
    {
        $data = TimeSheet::find($id);
        return response()->json($data);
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
    public function show($id)
    {
        $data = TimeSheet::
                // with('timesheet.personiltimesheet.personil')
                with('client')
                ->with('pekerjaan')
                ->with('filmpendek')
                ->with('filmpanjang')
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->where('id', $id)->first();

        return view('timesheet.show')->with('data', $data);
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

    public function updatedaily(Request $request)
    {
        $post = TimeSheet::where('id', $request->id)->update(
            [
                'status_daily' => $request->status,
                'keterangan_daily' => $request->keterangan,
            ]);
        
        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);

        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan', $request]);
        }
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $post = TimeSheet::where('id', $request->id)->update(
            [
                'status' => 'disetujui'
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $datatimesheet = TimeSheet::where('id', $id)->first();

        $postpersonil = Personil::
            where('id', $datatimesheet->idpersonil)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->update([
                'saldo_film_pendek' => DB::raw('saldo_film_pendek + '.$datatimesheet->produksi_film_pendek),
                'saldo_film_panjang' => DB::raw('saldo_film_panjang + '.$datatimesheet->produksi_film_panjang)
            ]);
        
        if($postpersonil){
            $post = TimeSheet::find($id)->delete();

            if($post){
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
            }else{
                return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
            }
        }
    }

    public function personil(Request $request)
    {
        if($request->ajax()){
            $data = PersonilTimesheet::
                with('personil')
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->where('idtimesheet', $request->idtimesheet)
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
    }

    public function perhitungan(Request $request)
    {
        if($request->ajax()){
            $q = "personil_timesheets.idpersonil as id, 
                    personils.nama, (select count(1) 
                    from personil_timesheets 
                    inner join time_sheets on personil_timesheets.idtimesheet = time_sheets.id 
                    where time_sheets.idperusahaan = '".Session::get('idperusahaan')."'
                    and personil_timesheets.idpersonil=personils.id 
                    and time_sheets.status='disetujui'
                    and time_sheets.tanggal >= '".$this->converttanggal($request->tanggalawal)."'
                    and time_sheets.tanggal <= '".$this->converttanggal($request->tanggalakhir)."'";
                    if(!empty($request->shift)){
                        $q = $q." and time_sheets.shift ='". $request->shift."'";
                    }
                    
                    $q = $q." ) as jumlah_timesheet";

                    

            $query = PersonilTimesheet::
                join('personils', 'personil_timesheets.idpersonil', '=', 'personils.id')
                ->where('personils.idperusahaan', Session::get('idperusahaan'))
                ->selectRaw($q);

                $data = $query->distinct()
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('perhitungan_timesheet.index'); 
    }

    public function detailtimesheet(Request $request)
    {
        $data = PersonilTimesheet::
            join('personils', 'idpersonil', '=', 'personils.id')
            ->selectRaw("
                personil_timesheets.idpersonil as id, 
                personils.nama, (select count(1) 
                from personil_timesheets 
                inner join time_sheets on personil_timesheets.idtimesheet = time_sheets.id 
                where 
                time_sheets.idperusahaan = '".Session::get('idperusahaan')."'
                and personil_timesheets.idpersonil=personils.id 
                and time_sheets.status='disetujui'
                and time_sheets.tanggal >= '".$this->converttanggal($request->tanggalawal)."'
                and time_sheets.tanggal <= '".$this->converttanggal($request->tanggalakhir)."') as jumlah_timesheet
            ")
            ->where('idpersonil', $request->id)
            ->distinct()
            ->first();

        return view('perhitungan_timesheet.show')->with('data', $data); 
    }

    public function datatimesheet(Request $request)
    {
        if($request->ajax()){

            $data = PersonilTimesheet::
                with('personil')
                
                // ->with('pekerjaan')
                ->with('timesheet.client')
                ->with('timesheet.pekerjaan')
                ->join('time_sheets', 'personil_timesheets.idtimesheet', '=', 'time_sheets.id')
                ->where('time_sheets.idperusahaan', Session::get('idperusahaan'))
                ->where('personil_timesheets.idpersonil', $request->idpersonil)
                ->where('time_sheets.status', 'disetujui')
                ->whereDate('tanggal', '>=', $this->converttanggal($request->tanggalawal))
                ->whereDate('tanggal', '<=', $this->converttanggal($request->tanggalakhir))
                ->get();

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

    function laporan(Request $request){
        // echo $request->tanggalawal;
        $query = TimeSheet::
            // with('timesheet.personiltimesheet.personil')
            with('client')
            ->with('pekerjaan')
            ->with('daerahproject')
            ->with('filmpendek')
            ->with('filmpanjang')
            ->where('idperusahaan', Session::get('idperusahaan'));

            // ->where('idpersonil', $request->idpersonil);

        // if(!empty($request->tanggalawal)){
            $tglawal = $request->tanggalawal;
            $tglakhir = $request->tanggalakhir;
            $query->whereDate('tanggal', '>=', $this->converttanggal($tglawal));
            $query->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
            // $query->whereHas('timesheets', function ($q) use ($tglawal, $tglakhir) {
            //     return $q->whereDate('tanggal', '>=', $this->converttanggal($tglawal))
            //     ->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
            // });
        // }

        $data = $query
            ->orderBy('tanggal', 'asc')
            ->orderBy('idclient', 'asc')
            ->get();
        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";

        $datatanggal = TimeSheet::select(
            'tanggal'
        )
            ->whereDate('tanggal', '>=', $this->converttanggal($tglawal))
            ->whereDate('tanggal', '<=', $this->converttanggal($tglakhir))
            ->distinct()
            ->get();

        return view('timesheet.laporan')
            ->with('data', $data)
            ->with('datatanggal', $datatanggal);
    }

    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }
}
