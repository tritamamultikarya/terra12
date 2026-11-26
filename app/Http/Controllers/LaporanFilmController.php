<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeSheet;
use App\Models\PersonilTimesheet;
use DataTables;
use Session;
use DB;

class LaporanFilmController extends Controller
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

            $query = TimeSheet::
                // with('timesheet.personiltimesheet.personil')
                with('client')
                ->with('pekerjaan')
                ->with('filmpendek')
                ->with('filmpanjang')
                ->with('personiltimesheet.personil')
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->where('idpekerjaan', 1);

            // if(!empty($request->tanggalawal)){
                
                $query->whereDate('tanggal', '>=', $this->converttanggal($tglawal));
                $query->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
                // $query->whereHas('timesheet', function ($q) use ($tglawal, $tglakhir) {
                //     return $q->whereDate('tanggal', '>=', $this->converttanggal($tglawal))
                //     ->whereDate('tanggal', '<=', $this->converttanggal($tglakhir));
                // });
            // }

            $data = $query
                ->orderBy('tanggal', 'DESC')
                ->get();

            $datatotal = TimeSheet::
                selectRaw(
                    '
                    sum(produksi_film_pendek) as total_film_pendek,
                    sum(produksi_film_panjang) as total_film_panjang
                    '
                )
                ->where('idpekerjaan', 1)
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->whereDate('tanggal', '>=', $this->converttanggal($tglawal))
                ->whereDate('tanggal', '<=', $this->converttanggal($tglakhir))
                ->first();

            return Datatables::of($data)
                ->with([
                    "total_film_pendek" => $datatotal->total_film_pendek,
                    "total_film_panjang" => $datatotal->total_film_panjang,
                ])
                ->addIndexColumn()
                // ->addColumn('action', function($row){
                //         // $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Approval" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Approval</a>';
                //         // $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                //         $btn = ' <a href="javascript:void(0)" data-toggle="modal"  data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-info btn-sm detailData">Detail</a>';
                        
                //         return $btn;
                // })
                ->rawColumns(['action'])
                ->make(true);
        }
        

        return view('laporan_film.index');   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('laporan_film.form'); 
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = TimeSheet::find($id);
        return response()->json($data);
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
        // $customMessages = [
        //     'required' => ':attribute masih kosong.',
        // ];

        // $validator = \Validator::make($request->all(), [
        //     'nama_jabatan' => 'required',
        // ], $customMessages);
        
        // if ($validator->fails()) {
        //     return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
        // }

        $post = TimeSheet::where('id', $request->id)
            ->update([
                'aktual_film_pendek' => $request->aktual_film_pendek,
                'aktual_film_panjang' => $request->aktual_film_panjang,
            ]);

        if($post){
            $datafilm =  TimeSheet::
                where('id', $request->id)
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->first();

            $datapersoniltimesheet = PersonilTimesheet::
                where('idtimesheet', $request->id)
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->get();

            $vrspendek = $datafilm->ambil_film_pendek  - $request->aktual_film_pendek - $datafilm->kembali_film_pendek;
            $vrspanjang = $datafilm->ambil_film_panjang - $request->aktual_film_panjang - $datafilm->kembali_film_panjang;

            $trspendek = $vrspendek / count($datapersoniltimesheet);
            $trspanjang = $vrspanjang / count($datapersoniltimesheet);

            $tpspendek = $request->aktual_film_pendek / count($datapersoniltimesheet);
            $tpspanjang = $request->aktual_film_panjang / count($datapersoniltimesheet);
            // print_r($trspendek);
            // exit;
            $berhasil = 0;

            for ($i=0; $i < count($datapersoniltimesheet); $i++) { 
                // DB::statement("update personil_timesheets set reshoot_film_pendek=reshoot_film_pendek + ".$trspendek.", reshoot_film_panjang=reshoot_film_panjang + ".$trspanjang." where idtimesheet=".$request->id." and idpersonil=".$datapersoniltimesheet[$i]->idpersonil);
                $postupersoniltimesheet =  PersonilTimesheet::
                    where('idtimesheet', $request->id)
                    ->where('idperusahaan', Session::get('idperusahaan'))
                    ->where('idpersonil', $datapersoniltimesheet[$i]->idpersonil)
                    ->update([
                        // 'reshoot_film_pendek' => DB::raw('reshoot_film_pendek + '.$trspendek),
                        // 'reshoot_film_panjang' => DB::raw('reshoot_film_panjang + '.$trspanjang)
                        'reshoot_film_pendek' => $trspendek,
                        'reshoot_film_panjang' => $trspanjang,
                        'produksi_film_pendek' => $tpspendek,
                        'produksi_film_panjang' => $tpspanjang,
                    ]);

                if($postupersoniltimesheet){
                    $berhasil = 1;
                }else{
                    $berhasil = 0;
                }
            }

            if($berhasil==1){
                TimeSheet::
                    where('id', $request->id)
                    ->where('idperusahaan', Session::get('idperusahaan'))
                    ->update([
                        'gagal_film_pendek' => $vrspendek,
                        'gagal_film_panjang' => $vrspanjang
                    ]);

                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
            }else{
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
            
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
        //
    }

    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }
}
