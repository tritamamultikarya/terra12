<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PersonilTimesheet;
use Tymon\JWTAuth\Facades\JWTAuth; 

class ApiReshootProduksiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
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
            ->where('personils.id', $params['idpersonil']);

        if(!empty($params['tanggalawal'])){
            $query->whereDate('tanggal', '>=', $this->converttanggal($params['tanggalawal']))
                ->whereDate('tanggal', '<=', $this->converttanggal($params['tanggalakhir']));
        }

        $data = $query->groupBy('personils.nama', 'personil_timesheets.idpersonil')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function detail(){
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $data = PersonilTimesheet::
            with('personil')
            
            // ->with('pekerjaan')
            
            ->with('timesheet.client')
            ->with('timesheet.pekerjaan')
            ->join('time_sheets', 'personil_timesheets.idtimesheet', '=', 'time_sheets.id')
            ->where('personil_timesheets.idpersonil', $params['idpersonil'])
            // ->where('time_sheets.status', 'disetujui')
            ->whereDate('tanggal', '>=', $this->converttanggal($params['tanggalawal']))
            ->whereDate('tanggal', '<=', $this->converttanggal($params['tanggalakhir']))
            ->where('time_sheets.idpekerjaan', 1)
            ->get();

        return response()->json([
            'success' => true,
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
