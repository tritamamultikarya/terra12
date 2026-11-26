<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Requests\UpdateStatusProjectRequest;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\DetailProject;
use App\Models\Satuan;
use App\Models\Client;
use App\Models\Personil;
use App\Models\Pekerjaan;
use App\Models\DeskripsiItem;
use App\Models\InvoiceDetail;
use App\Models\DeskripsiLainnya;
use App\Models\InvoiceLainnya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use DataTables;
use Session;
use DB;

class InvoiceController extends Controller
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
                selectRaw('
                    invoices.*,
                    projects.client,
                    projects.no_po,
                    clients.nama_perusahaan,
                    projects.pekerjaan, 
                    projects.nominal,
                    projects.status,
                    projects.keterangan_status,
                    projects.rentang_waktu_awal,
                    projects.rentang_waktu_akhir,
                    projects.pekerjaan,
                    datediff(now(), invoices.tanggal_kadaluarsa) as jumlah_hari
                ')
                ->join('projects', 'invoices.idproject', '=', 'projects.id')
                ->join('clients', 'projects.idclient', '=', 'clients.id')
                ->where('invoices.idperusahaan', Session::get('idperusahaan'));
               
            if($request->pencarian=="telat"){
                $query->whereRaw("datediff(now(), invoices.tanggal_kadaluarsa) > 0 and projects.status != 'lunas'");
            }else if($request->pencarian=="belum_bayar"){
                $query->whereRaw("invoices.tanggal_buat is not null and projects.status != 'lunas'");
            }else if($request->pencarian=="invoice_dikirim"){
                $query->whereRaw("invoices.tanggal_buat is not null and projects.status = 'invoice_dikirim'")
                    ->whereDate('tanggal_buat', '>=', $this->converttanggal($request->tanggalawal))
                    ->whereDate('tanggal_buat', '<=', $this->converttanggal($request->tanggalakhir));
            }else if($request->pencarian=="lunas"){
                $query->whereRaw("projects.status = 'lunas'")
                    ->whereDate('tanggal_pelunasan', '>=', $this->converttanggal($request->tanggalawal))
                    ->whereDate('tanggal_pelunasan', '<=', $this->converttanggal($request->tanggalakhir));
            }else{
                $query->whereIn('projects.status', ['invoice_dibuat', 'invoice_dicetak', 'invoice_dikirim', 'lunas'])
                    ->whereDate('tanggal_buat', '>=', $this->converttanggal($request->tanggalawal))
                    ->whereDate('tanggal_buat', '<=', $this->converttanggal($request->tanggalakhir));
            }

            $data = $query->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idproject.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm mb-1 mr-1 detailData">Detail</a>';
                        $btn = $btn.'<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm mb-1 editData">Edit</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idproject.'" data-original-title="Status Project" data-target="#modal-status" class="btn btn-info btn-sm mb-1 setStatusData">Set Status</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm mb-1 deleteData">Delete</a>';
                        // if($row->project[0]->status=="invoice_dibuat"){
                            
                        //     // $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm mb-1 deleteData">Delete</a>';
                        //     $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idproject.'" data-original-title="Status Project" data-target="#modal-status" class="btn btn-info btn-sm mb-1 setStatusData">Set Status</a>';
                        //     // $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idproject.'" data-original-title="Detail Project" data-target="#modal-invoice" class="btn btn-dark btn-sm mb-1 setDetailProjectData">Set Detail Project</a>';
                        // }else if($row->project[0]->status=="invoice_dicetak" || $row->project[0]->status=="invoice_dikirim"){
                        //     $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idproject.'" data-original-title="Detail Project" data-target="#modal-invoice" class="btn btn-dark btn-sm mb-1 setDetailProjectData">Set Detail Project</a>';
                        //     $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->idproject.'" data-original-title="Status Project" data-target="#modal-status" class="btn btn-info btn-sm mb-1 setStatusData">Set Status</a>';
                        // }
                        
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $datapekerjaan = Pekerjaan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('alias', 'id');

        $datadeskripsiitem = DeskripsiItem::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama_item', 'id');

        $datasatuan = Satuan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama', 'id');
        
        return view('invoice.index')
            ->with(compact('datapekerjaan'))
            ->with(compact('datadeskripsiitem'))
            ->with(compact('datasatuan'));
    }

    public function dataproject(Request $request)
    {
        if($request->ajax()){

            if(empty($request->idproject)){
                $data = Project::
                    with('clients')
                    ->select(['projects.*',
                        'clients.nama_perusahaan',
                        'clients.pic_client',
                        'clients.no_telp_client'
                    ])
                    // selectRaw('
                    //     projects.rentang_waktu_awal,
                    //     projects.rentang_waktu_akhir,
                    //     projects.pekerjaan,
                    //     clients.nama_perusahaan,
                    //     clients.pic_client,
                    //     clients.no_telp_client,
                    //     projects.keterangan'
                    // )
                    ->join('clients', 'projects.idclient', '=', 'clients.id')
                    ->where('projects.idperusahaan', Session::get('idperusahaan'))
                    ->whereNotIn('projects.status', ['invoice_dikirim', 'lunas'])
                    // ->where('projects.status', '=', 'dokumen_complete')
                    // ->whereIn('status', ['dokumen_complete'])
                    ->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->editColumn('select_orders', static function ($row) {
                        return '<input type="radio" name="project" class="cRadio" value="'.$row->id.'" data-notelp="'.$row->clients[0]->no_telp_client.'" data-pic="'.$row->clients[0]->pic_client.'"/>';
                    })->rawColumns(['select_orders'])
                    ->make(true);
            }else{
                $data = Project::
                    with('clients')
                    ->select(['projects.*',
                        'clients.nama_perusahaan',
                        'clients.pic_client',
                        'clients.no_telp_client'
                    ])
                    // selectRaw('
                    //     projects.rentang_waktu_awal,
                    //     projects.rentang_waktu_akhir,
                    //     projects.pekerjaan,
                    //     clients.nama_perusahaan,
                    //     clients.pic_client,
                    //     clients.no_telp_client,
                    //     projects.keterangan'
                    // )
                    ->join('clients', 'projects.idclient', '=', 'clients.id')
                    ->where('projects.idperusahaan', Session::get('idperusahaan'))
                    // ->where('projects.status', '=', 'dokumen_complete')
                    ->where('projects.id', $_GET['idproject'])
                    // ->whereIn('status', ['dokumen_complete'])
                    ->get();

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->editColumn('select_orders', static function ($row) {
                        return '<input type="radio" name="project" class="cRadio" value="'.$row->id.'" data-notelp="'.$row->clients[0]->no_telp_client.'" checked/>';
                    })->rawColumns(['select_orders'])
                    ->make(true);
            }
            
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('invoice.form');
    }

    public function createlangsung()
    {
        $dataperusahaan = Client::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama_perusahaan', 'id');

        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama', 'id');

        return view('invoice.form_langsung')
            ->with(compact('dataperusahaan'))
            ->with(compact('datapersonil'));
    }

    public function buatinvoice()
    {
        $datapekerjaan = Pekerjaan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('alias', 'id');

        $datadeskripsiitem = DeskripsiItem::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama_item', 'id');

        $datasatuan = Satuan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama', 'id');

        $datadeskripsilainnya = DeskripsiLainnya::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama_deskripsi', 'id');

        return view('invoice.form_invoice')
            ->with(compact('datapekerjaan'))
            ->with(compact('datadeskripsiitem'))
            ->with(compact('datadeskripsilainnya'))
            ->with(compact('datasatuan'));
    }

    public function formupdate()
    {
        $datapekerjaan = Pekerjaan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('alias', 'id');

        $datadeskripsiitem = DeskripsiItem::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama_item', 'id');

        $datasatuan = Satuan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->pluck('nama', 'id');
        
        return view('invoice.form_update_invoice')
            ->with(compact('datapekerjaan'))
            ->with(compact('datadeskripsiitem'))
            ->with(compact('datasatuan'));
    }

    public function createdetail()
    {
        $datasatuan = Satuan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        return view('invoice.form_set_detail')
            ->with('datasatuan', $datasatuan);
    }

    public function createstatus()
    {
        return view('invoice.form_status');
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreInvoiceRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreInvoiceRequest $request)
    {
        // $datainvoice = Invoice::where('nomor', trim($request->nomor))->first();

        // if(empty($datainvoice)){

            // return response()->json(['success'=>false, 'pesan'=>round("14000.68",0)]);

            DB::beginTransaction();

            $total = str_replace(",", ".", str_replace(".", "",$request->nominal)) + str_replace(",", ".", str_replace(".", "",$request->ppn)) - str_replace(",", ".", str_replace(".", "",$request->pph23));
            $tanggalpelunasan = null;
            if($request->status=="lunas"){
                $vtanggalpelunasan = explode("-", $request->tanggal_pelunasan);
                $tanggalpelunasan = $vtanggalpelunasan[2]."-".$vtanggalpelunasan[1]."-".$vtanggalpelunasan[0];
            }
            
            $post = Invoice::create(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'nomor' => trim($request->nomor), 
                // 'po_number' => $request->po_number, 
                // 'kwitansi_number' => $request->kwitansi_number, 
                'harga_project' => str_replace(".", "",$request->nominal), 
                'ppn' => str_replace(".", "",$request->ppn), 
                'pph' => str_replace(".", "",$request->pph23),
                'total' => $total,
                'idproject' => $request->project, 
                'tanggal_buat' => $this->converttanggal($request->tanggal),
                'tanggal_kadaluarsa' => date('Y-m-d', strtotime($this->converttanggal($request->tanggal). ' + 14 days')),
                'tanggal_pelunasan' => $tanggalpelunasan,
            ]);
        
            if($post){
                Project::where('id', $request->project)->update(
                    [
                        'nominal' => $total,
                        'no_telp_client' => $request->no_telp,
                        'status' => $request->status
                    ]);

                $dataproject = Project::where('id', $request->project)->first();

                Client::where('id', $dataproject->idclient)->update(
                [
                    'pic_client' => $request->pic,
                    'no_telp_client' => $request->no_telp,
                ]);

                TrackingController::store(Session::get('iduser'), $request->project, $request->status, "");

                DB::commit();

                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);

            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        // }else{
        //     return response()->json(['success'=>false, 'pesan'=>'Data sudah ada']);
        // }
    }

    public function storelangsung(Request $request)
    {
        DB::beginTransaction();
        
        $vtanggalmulai = explode("-", $request->tanggal_mulai);
        $tanggalmulai = $vtanggalmulai[2]."-".$vtanggalmulai[1]."-".$vtanggalmulai[0];

        $vtanggalselesai = explode("-", $request->tanggal_selesai);
        $tanggalselesai = $vtanggalselesai[2]."-".$vtanggalselesai[1]."-".$vtanggalselesai[0];

        $total = str_replace(",", ".", str_replace(".", "",$request->nominal)) + str_replace(",", ".", str_replace(".", "",$request->ppn)) - str_replace(",", ".", str_replace(".", "",$request->pph23));
        $tanggalpelunasan = null;
        if($request->status=="lunas"){
            $vtanggalpelunasan = explode("-", $request->tanggal_pelunasan);
            $tanggalpelunasan = $vtanggalpelunasan[2]."-".$vtanggalpelunasan[1]."-".$vtanggalpelunasan[0];
        }

        $postproject = Project::create(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'idclient' => $request->client, 
            'no_po' => $request->no_po,
            'pekerjaan' => $request->pekerjaan,
            'rentang_waktu_awal' => $tanggalmulai,
            'rentang_waktu_akhir' => $tanggalselesai,
            'nominal' => $total,
            'pic' => $request->pic,
            'no_telp_pic' => $request->no_telp,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'iduser' => Session::get('iduser')
        ]);

        if($postproject){
            $postinvoice = Invoice::create(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'nomor' => trim($request->nomor), 
                // 'po_number' => $request->po_number, 
                // 'kwitansi_number' => $request->kwitansi_number, 
                'harga_project' => str_replace(".", "",$request->nominal), 
                'ppn' => str_replace(".", "",$request->ppn), 
                'pph' => str_replace(".", "",$request->pph23),
                'total' => $total,
                'idproject' => $postproject->id, 
                'tanggal_buat' => $this->converttanggal($request->tanggal),
                'tanggal_kadaluarsa' => date('Y-m-d', strtotime($this->converttanggal($request->tanggal). ' + 14 days')),
                'tanggal_pelunasan' => $tanggalpelunasan,
            ]);
        
            if($postinvoice){
                $dataproject = Project::where('id', $postproject->id)->first();

                Client::where('id', $dataproject->idclient)->update(
                [
                    'pic_client' => $request->pic,
                    'no_telp_client' => $request->no_telp,
                ]);

                TrackingController::store(Session::get('iduser'), $postproject->id, $request->status, "");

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

    public function storeinvoice(Request $request)
    {
        DB::beginTransaction();

        $messages = [
            'required' => ':attribute masih kosong.',
        ];

        $attributes = [
            'nomor' => 'Nomor Invoice',
            'tanggal' => 'Tanggal Invoice',
            'status' => 'Status',
            'pic' => 'PIC Client',
            'no_telp' => 'No. Telp PIC',
            'spekerjaan.*' => 'Pekerjaan',
            'deskripsiitem.*' => 'Deskripsi Item',
            'qty.*' => 'Qty',
            'satuan.*' => 'Satuan',
            'harga.*' => 'Harga',
            'total.*' => 'Total',
            'subtotal' => 'Subtotal',
            'deskripsilainnya.*' => 'Deskripsi Lainnya',
            'jenis.*' => 'Jenis',
            'hargalainnya.*' => 'Harga',
            'totallainnya.*' => 'Total',
            'ppn' => 'PPN',
            'pph23' => 'PPH 23',
            'grandtotal' => 'Grand Total',
            'tanggalpekerjaan.*' => 'Tanggal Pekerjaan',
        ];

        $validator = \Validator::make($request->all(), [
            'nomor' => 'required|string',
            'tanggal' => 'required|string',
            'tanggalpekerjaan.*' => 'required|string',
            'status' => 'required|string',
            'pic' => 'required|string',
            'no_telp' => 'required|string',
            'spekerjaan.*' => 'required|string',
            'pekerjaan.*' => 'required|string',
            'deskripsiitem.*' => 'required|string',
            'qty.*' => 'required|string',
            'satuan.*' => 'required|string',
            'harga.*' => 'required|string',
            'total.*' => 'required|string',
            'subtotal' => 'required|string',
            'deskripsilainnya.*' => 'required|string',
            'jenis.*' => 'required|string',
            'hargalainnya.*' => 'required|string',
            'totallainnya.*' => 'required|string',
            'ppn' => 'required|string',
            'pph23' => 'required|string',
            'grandtotal' => 'required|string',
        ],$messages, $attributes);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); // Return errors as JSON
        }

        // print_r($request->all());
        // die();

        $detailinvoice = array();
        $detailinvoicelainnya = array();

        $tanggalpelunasan = null;
        if($request->status=="lunas"){
            $vtanggalpelunasan = explode("-", $request->tanggal_pelunasan);
            $tanggalpelunasan = $vtanggalpelunasan[2]."-".$vtanggalpelunasan[1]."-".$vtanggalpelunasan[0];
        }

        $postinvoice = Invoice::create(
            [
                'idperusahaan' => Session::get('idperusahaan'),
                'nomor' => trim($request->nomor), 
                // 'po_number' => $request->po_number, 
                // 'kwitansi_number' => $request->kwitansi_number, 
                'harga_project' => str_replace(".", "",$request->subtotal), 
                'ppn' => str_replace(".", "",$request->ppn), 
                'pph' => str_replace(".", "",$request->pph23),
                'total' => str_replace(".", "", $request->grandtotal),
                'idproject' => $request->project, 
                'tanggal_buat' => $this->converttanggal($request->tanggal),
                'tanggal_kadaluarsa' => date('Y-m-d', strtotime($this->converttanggal($request->tanggal). ' + 14 days')),
                'tanggal_pelunasan' => $tanggalpelunasan,
                'additional' => nl2br($request->additional),
            ]);

        if($postinvoice){
            for ($i=0; $i < count($request->arrval); $i++) {
                $detailinvoice [] = [
                    'idperusahaan' => Session::get('idperusahaan'),
                    'idpekerjaan' => $request->pekerjaan[$request->arrval[$i]],
                    'iddeskripsiitem' => $request->deskripsiitem[$request->arrval[$i]],
                    'qty' => str_replace(".", "",$request->qty[$request->arrval[$i]]),
                    'idsatuan' => $request->satuan[$request->arrval[$i]],
                    'harga' => str_replace(".", "",$request->harga[$request->arrval[$i]]),
                    'total_harga' => str_replace(".", "",$request->total[$request->arrval[$i]]),
                    'idinvoice' => $postinvoice->id,
                    'tanggal_pekerjaan' => $this->converttanggal($request->tanggalpekerjaan[$request->arrval[$i]]),
                    'tanggal' => date('Y-m-d'),
                ];
            }

            if(!empty($request->hargalainnya)){

                for ($i=0; $i < count($request->hargalainnya); $i++) {
                    $detailinvoicelainnya [] = [
                        'idinvoice' => $postinvoice->id,
                        'idperusahaan' => Session::get('idperusahaan'),
                        'iddeskripsilainnya' => $request->deskripsilainnya[$i],
                        'jenis' => $request->jenis[$i],
                        'nominal' => str_replace(".", "",$request->hargalainnya[$i]),
                        'total' => str_replace(".", "",$request->totallainnya[$i]),
                    ];
                }

            }

            $post = InvoiceDetail::insert($detailinvoice);

            if($post){
                InvoiceLainnya::insert($detailinvoicelainnya);

                Project::where('id', $request->project)->update(
                    [
                        'nominal' => str_replace(".", "",$request->subtotal),
                        'no_telp_client' => $request->no_telp,
                        'status' => $request->status
                    ]);
                DB::commit();
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan', 'idproject'=>$request->project]);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        }else{
            DB::rollback();
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }
    
    public function updatestatus(UpdateStatusProjectRequest $request)
    {
        if($request->status=="lunas"){
            $customMessages = [
                'required' => ':attribute masih kosong.',
            ];
    
            $validator = \Validator::make($request->all(), [
                'tanggal_pelunasan' => 'required',
            ], $customMessages);
            
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
            }
        }
        
        $post = Project::where('id', $request->idproject)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->update(
            [
                'status' => $request->status, 
                'keterangan_status' => $request->keterangan
            ]);

        if($post){
            if($request->status=="lunas"){
                $vtanggalpelunasan = explode("-", $request->tanggal_pelunasan);
                $tanggalpelunasan = $vtanggalpelunasan[2]."-".$vtanggalpelunasan[1]."-".$vtanggalpelunasan[0];

                Invoice::where('idproject', $request->idproject)
                    ->where('idperusahaan', Session::get('idperusahaan'))
                    ->update([
                        'tanggal_pelunasan' => $tanggalpelunasan, 
                    ]);
            }

            TrackingController::store(Session::get('iduser'), $request->idproject, $request->status, $request->keterangan);
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);

        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    public function updatestatusinvoicedicetak(Request $request){
        $post = Project::where('id', $request->idproject)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->update(
            [
                'status' => 'invoice_dicetak'
            ]);

        if($post){
            TrackingController::store(Session::get('iduser'), $request->idproject, "invoice_dicetak", "");
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);

        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    public function cetakinvoice()
    {
        $data = Project::
            where('projects.id', $_GET['idproject'])
            ->with('clients')
            ->with('invoice')
            ->with('invoice.invoicedetail')
            ->with('invoice.invoicedetail.satuan')
            ->with('invoice.invoicedetail.pekerjaans')
            ->with('invoice.invoicedetail.deskripsiitem')
            ->with('invoice.invoicelainnya')
            ->with('invoice.invoicelainnya.deskripsilainnya')
            ->where('projects.idperusahaan', Session::get('idperusahaan'))
            // ->join('clients', 'projects.idclient', '=', 'clients.id')
            // ->join('invoices', 'projects.id', '=', 'invoices.idproject')
            ->get();

        // echo "<pre>";
        // print_r($data);
        // die();
        // echo "</pre>";

        // $data = Invoice::
        //     join('projects', 'invoices.idproject', '=', 'projects.id')
        //     ->join('detail_projects', 'invoices.idproject', '=', 'detail_projects.idproject')
        //     ->join('satuans', 'detail_projects.idsatuan', '=', 'satuans.id')
        //     ->where('invoices.idproject', $_GET['idproject'])
        //     ->orderBy('detail_projects.tanggal', 'asc')
        //     ->get(['invoices.*', 'projects.*', 'detail_projects.*', 'satuans.nama as nama_satuan']);
        $pdf = Pdf::loadView('invoice.cetak_invoice', ['data' => $data]);
        return $pdf->setPaper('a4', 'portrait')->stream('invoice.pdf', array("Attachment" => false));
    }

    public function cetakkwitansi()
    {
        $data = Invoice::
            join('projects', 'invoices.idproject', '=', 'projects.id')
            ->join('detail_projects', 'invoices.idproject', '=', 'detail_projects.idproject')
            ->join('satuans', 'detail_projects.idsatuan', '=', 'satuans.id')
            ->where('projects.idperusahaan', Session::get('idperusahaan'))
            ->where('invoices.idproject', $_GET['idproject'])
            ->orderBy('detail_projects.tanggal', 'asc')
            ->get(['invoices.*', 'projects.*', 'detail_projects.*', 'satuans.nama as nama_satuan']);

        return view('invoice.cetak_kwitansi')
            ->with('data', $data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Project::
            with('clients')
            ->with('invoice')
            ->with('invoice.invoicedetail')
            ->with('invoice.invoicelainnya')
            ->with('invoice.invoicedetail.satuan')
            ->with('invoice.invoicedetail.pekerjaans')
            ->with('invoice.invoicedetail.deskripsiitem')
            ->with('invoice.invoicelainnya.deskripsilainnya')
            ->where('projects.id', $id)
            ->where('projects.idperusahaan', Session::get('idperusahaan'))
            // ->join('clients', 'projects.idclient', '=', 'clients.id')
            // ->join('invoices', 'projects.id', '=', 'invoices.idproject')
            ->get();
        // echo "<pre>";
        // print_r($data[0]->invoice[0]->invoicedetail->pekerjaan);
        // echo "</pre>";
        // die();

        // $datadetail = DetailProject::
        //     where('idproject', $id)
        //     ->where('idperusahaan', Session::get('idperusahaan'))   
        //     ->get();

        return view('invoice.show')
            ->with('data', $data);
            // ->with('datadetail', $datadetail);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Invoice::
            with('project')
            ->with('project.clients')
            ->with('invoicedetail')
            ->with('invoicedetail.satuan')
            ->with('invoicedetail.pekerjaans')
            ->with('invoicedetail.deskripsiitem')
            ->where('invoices.id', $id)
            ->where('invoices.idperusahaan', Session::get('idperusahaan'))
            ->get();
        // $data = Project::
        //     where('invoices.id', $id)
        //     ->with('clients')
        //     ->with('invoice')
        //     ->with('invoice.invoicedetail')
        //     ->with('invoice.invoicedetail.satuan')
        //     ->with('invoice.invoicedetail.pekerjaans')
        //     ->with('invoice.invoicedetail.deskripsiitem')
        //     // ->join('clients', 'projects.idclient', '=', 'clients.id')
        //     // ->join('invoices', 'projects.id', '=', 'invoices.idproject')
        //     ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateInvoiceRequest  $request
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateInvoiceRequest $request)
    {
        DB::beginTransaction();

        $messages = [
            'required' => ':attribute masih kosong.',
        ];

        $attributes = [
            'nomor' => 'Nomor Invoice',
            'tanggal' => 'Tanggal Invoice',
            'tanggalpekerjaan.*' => 'Tanggal Pekerjaan',
            'status' => 'Status',
            'pic' => 'PIC Client',
            'no_telp' => 'No. Telp PIC',
            'spekerjaan.*' => 'Pekerjaan',
            'deskripsiitem.*' => 'Deskripsi Item',
            'qty.*' => 'Qty',
            'satuan.*' => 'Satuan',
            'harga.*' => 'Harga',
            'total.*' => 'Total',
            'subtotal' => 'Subtotal',
            'ppn' => 'PPN',
            'pph23' => 'PPH 23',
            'grandtotal' => 'Grand Total',
        ];

        $validator = \Validator::make($request->all(), [
            'nomor' => 'required|string',
            'tanggal' => 'required|string',
            'tanggalpekerjaan.*' => 'required|string',
            'status' => 'required|string',
            'pic' => 'required|string',
            'no_telp' => 'required|string',
            'spekerjaan.*' => 'required|string',
            'pekerjaan.*' => 'required|string',
            'deskripsiitem.*' => 'required|string',
            'qty.*' => 'required|string',
            'satuan.*' => 'required|string',
            'harga.*' => 'required|string',
            'total.*' => 'required|string',
            'subtotal' => 'required|string',
            'ppn' => 'required|string',
            'pph23' => 'required|string',
            'grandtotal' => 'required|string',
        ],$messages, $attributes);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); // Return errors as JSON
        }

        // echo "<pre>";
        // print_r($request->all());
        // echo "</pre>";
        // die();

        $detailinvoice = array();
        $tanggalpelunasan = null;
        if($request->status=="lunas"){
            $vtanggalpelunasan = explode("-", $request->tanggal_pelunasan);
            $tanggalpelunasan = $vtanggalpelunasan[2]."-".$vtanggalpelunasan[1]."-".$vtanggalpelunasan[0];
        }

        $postinvoice = Invoice::where('id', $request->id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->update(
            [
                'nomor' => trim($request->nomor), 
                // 'po_number' => $request->po_number, 
                // 'kwitansi_number' => $request->kwitansi_number, 
                'harga_project' => str_replace(".", "",$request->subtotal), 
                'ppn' => str_replace(".", "",$request->ppn), 
                'pph' => str_replace(".", "",$request->pph23),
                'total' => str_replace(".", "", $request->grandtotal),
                'idproject' => $request->project, 
                'tanggal_buat' => $this->converttanggal($request->tanggal),
                'tanggal_kadaluarsa' => date('Y-m-d', strtotime($this->converttanggal($request->tanggal). ' + 14 days')),
                'tanggal_pelunasan' => $tanggalpelunasan,
                'additional' => nl2br($request->additional),
            ]);

        InvoiceDetail::where('idinvoice', $request->id)
        ->where('idperusahaan', Session::get('idperusahaan'))
        ->delete();

        if($postinvoice){
            for ($i=0; $i < count($request->arrval); $i++) {
                $detailinvoice [] = [
                    'idperusahaan' => Session::get('idperusahaan'),
                    'idpekerjaan' => $request->pekerjaan[$request->arrval[$i]],
                    'iddeskripsiitem' => $request->deskripsiitem[$request->arrval[$i]],
                    'qty' => str_replace(".", "",$request->qty[$request->arrval[$i]]),
                    'idsatuan' => $request->satuan[$request->arrval[$i]],
                    'harga' => str_replace(".", "",$request->harga[$request->arrval[$i]]),
                    'total_harga' => str_replace(".", "",$request->total[$request->arrval[$i]]),
                    'idinvoice' => $request->id,
                    'tanggal_pekerjaan' => $this->converttanggal($request->tanggalpekerjaan[$request->arrval[$i]]),
                    'tanggal' => date('Y-m-d'),
                ];

            }

            $post = InvoiceDetail::insert($detailinvoice);

            if($post){
                Project::where('id', $request->project)
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->update(
                    [
                        'nominal' => str_replace(".", "",$request->subtotal),
                        'no_telp_client' => $request->no_telp,
                        'status' => $request->status
                    ]);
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

        // $total = str_replace(",", ".", str_replace(".", "",$request->nominal)) + str_replace(",", ".", str_replace(".", "",$request->ppn)) - str_replace(",", ".", str_replace(".", "",$request->pph23));
        
        // $tanggalpelunasan = null;
        // if($request->status=="lunas"){
        //     $vtanggalpelunasan = explode("-", $request->tanggal_pelunasan);
        //     $tanggalpelunasan = $vtanggalpelunasan[2]."-".$vtanggalpelunasan[1]."-".$vtanggalpelunasan[0];
        // }

        // $post = Invoice::where('id', $request->id)->update(
        // [
        //     'nomor' => $request->nomor, 
        //     // 'po_number' => $request->po_number, 
        //     // 'kwitansi_number' => $request->kwitansi_number, 
        //     'harga_project' => str_replace(".", "",$request->nominal), 
        //     'ppn' => str_replace(".", "",$request->ppn), 
        //     'pph' => str_replace(".", "",$request->pph23),
        //     'total' => $total,
        //     'tanggal_buat' => $this->converttanggal($request->tanggal),
        //     // 'tanggal_buat' => date("Y-m-d"),
        //     'tanggal_kadaluarsa' => date('Y-m-d', strtotime($this->converttanggal($request->tanggal). ' + 14 days')),
        //     'tanggal_pelunasan' => $tanggalpelunasan,
        // ]);
    
        // if($post){
        //     Project::where('id', $request->project)->update(
        //     [
        //         'nominal' => $total,
        //         'no_telp_client' => $request->no_telp,
        //         'status' => $request->status
        //     ]);

        //     $dataproject = Project::where('id', $request->project)->first();

        //     Client::where('id', $dataproject->idclient)->update(
        //     [
        //         'pic_client' => $request->pic,
        //         'no_telp_client' => $request->no_telp,
        //     ]);


        //     return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);

        // }else{
        //     return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        // }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Invoice::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }

    public function laporan(Request $request){
        $query = Invoice::
                selectRaw('
                    invoices.*,
                    projects.no_po,
                    projects.client,
                    clients.nama_perusahaan,
                    projects.pekerjaan, 
                    projects.nominal,
                    projects.status,
                    projects.keterangan_status,
                    projects.rentang_waktu_awal,
                    projects.rentang_waktu_akhir,
                    projects.pekerjaan,
                    datediff(now(), invoices.tanggal_kadaluarsa) as jumlah_hari
                ')
                ->join('projects', 'invoices.idproject', '=', 'projects.id')
                ->join('clients', 'projects.idclient', '=', 'clients.id')
                ->where('projects.idperusahaan', Session::get('idperusahaan'));
                
               
                
                if($request->pencarian=="telat"){
                    $query->whereRaw("datediff(now(), invoices.tanggal_kadaluarsa) > 0 and projects.status != 'lunas'");
                }else if($request->pencarian=="belum_bayar"){
                    $query->whereRaw("invoices.tanggal_buat is not null and projects.status != 'lunas'");
                }else if($request->pencarian=="invoice_dikirim"){
                    $query->whereRaw("invoices.tanggal_buat is not null and projects.status = 'invoice_dikirim'")
                        ->whereDate('tanggal_buat', '>=', $this->converttanggal($request->tanggalawal))
                        ->whereDate('tanggal_buat', '<=', $this->converttanggal($request->tanggalakhir));
                }else if($request->pencarian=="lunas"){
                    $query->whereRaw("projects.status = 'lunas'")
                        ->whereDate('tanggal_pelunasan', '>=', $this->converttanggal($request->tanggalawal))
                        ->whereDate('tanggal_pelunasan', '<=', $this->converttanggal($request->tanggalakhir));
                }else{
                    $query->whereIn('projects.status', ['invoice_dibuat', 'invoice_dicetak', 'invoice_dikirim', 'lunas'])
                        ->whereDate('tanggal_buat', '>=', $this->converttanggal($request->tanggalawal))
                        ->whereDate('tanggal_buat', '<=', $this->converttanggal($request->tanggalakhir));
                }

                $data = $query->get();

        return view('invoice.laporan')
            ->with('data', $data)
            ->with('tanggalawal', $request->tanggalawal)
            ->with('tanggalakhir', $request->tanggalakhir);
    }

    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }
}
