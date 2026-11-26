<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use Tymon\JWTAuth\Facades\JWTAuth; 
use Auth;

class ApiInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function show()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $jumlahbaris = 20;

        $querycount = Invoice::
            selectRaw("
                invoices.*,
                projects.id as idprojectp,
                projects.client,
                clients.nama_perusahaan,
                projects.pekerjaan, 
                projects.nominal,
                projects.status,
                date_format(invoices.tanggal_buat, '%d-%m-%Y') as tanggal_buat_invoice,
                date_format(invoices.tanggal_kadaluarsa, '%d-%m-%Y') as tanggal_kadaluarsa_invoice,
                case
                    when datediff(now(), invoices.tanggal_kadaluarsa) <= 0 then
                        '0'
                    when datediff(now(), invoices.tanggal_kadaluarsa) is null then
                        '0'
                    when datediff(now(), invoices.tanggal_kadaluarsa) > 0 and projects.status = 'lunas' then
                        '0'
                    else 
                        datediff(now(), invoices.tanggal_kadaluarsa) 
                    end as jumlah_hari,
                projects.no_telp_client
            ")
            ->rightJoin('projects', 'invoices.idproject', '=', 'projects.id')
            ->join('clients', 'projects.idclient', '=', 'clients.id');

            if(!empty($params['cari'])){
                $querycount->whereRaw("clients.nama_perusahaan like '%".$params['cari']."%'");
            }

            if(!empty($params['tanggalawal'])){
                $querycount->whereDate('projects.rentang_waktu_awal', '>=', $this->converttanggal($params['tanggalawal']))
                    ->whereDate('projects.rentang_waktu_awal', '<=', $this->converttanggal($params['tanggalakhir']));
            }

            if($params['jenis']=="telat"){
                $querycount->whereRaw("datediff(now(), invoices.tanggal_kadaluarsa) > 0 and projects.status != 'lunas'");
            }

            if($params['jenis']=="belum_bayar"){
                $querycount->whereRaw("invoices.tanggal_buat is not null and projects.status != 'lunas'");
            }

            if($params['jenis']=="lunas"){
                $querycount->whereRaw("projects.status = 'lunas'");
            }
            
            $datacount = $querycount->get()->count();

        $query = Invoice::
            selectRaw("
                invoices.*,
                projects.id as idprojectp,
                projects.client,
                clients.nama_perusahaan,
                projects.pekerjaan, 
                projects.nominal,
                projects.status,
                date_format(invoices.tanggal_buat, '%d-%m-%Y') as tanggal_buat_invoice,
                date_format(invoices.tanggal_kadaluarsa, '%d-%m-%Y') as tanggal_kadaluarsa_invoice,
                case
                    when datediff(now(), invoices.tanggal_kadaluarsa) <= 0 then
                        '0'
                    when datediff(now(), invoices.tanggal_kadaluarsa) is null then
                        '0'
                    when datediff(now(), invoices.tanggal_kadaluarsa) > 0 and projects.status = 'lunas' then
                        '0'
                    else 
                        datediff(now(), invoices.tanggal_kadaluarsa) 
                    end as jumlah_hari,
                projects.no_telp_client
            ")
            ->rightJoin('projects', 'invoices.idproject', '=', 'projects.id')
            ->join('clients', 'projects.idclient', '=', 'clients.id');

            if(!empty($params['cari'])){
                $query->whereRaw("clients.nama_perusahaan like '%".$params['cari']."%'");
            }

            if(!empty($params['tanggalawal'])){
                $query->whereDate('projects.rentang_waktu_awal', '>=', $this->converttanggal($params['tanggalawal']))
                    ->whereDate('projects.rentang_waktu_awal', '<=', $this->converttanggal($params['tanggalakhir']));
            }

            if($params['jenis']=="telat"){
                $query->whereRaw("datediff(now(), invoices.tanggal_kadaluarsa) > 0 and projects.status != 'lunas'");
            }

            if($params['jenis']=="belum_bayar"){
                $query->whereRaw("invoices.tanggal_buat is not null and projects.status != 'lunas'");
            }

            if($params['jenis']=="lunas"){
                $query->whereRaw("projects.status = 'lunas'");
            }
            
            $data = $query
                ->orderBy('projects.id', 'ASC')
                ->offset($params['offset'])
                ->limit($jumlahbaris)
                ->get();

        return response()->json([
            'success' => true,
            'jumlahhalaman' => ceil($datacount/$jumlahbaris),
            'jumlahbaris' => $jumlahbaris,
            'offset' => $params['offset'],
            'data' => $data,
            
        ]);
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
