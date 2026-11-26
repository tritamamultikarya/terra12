<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHistoryPersonilRequest;
use App\Http\Requests\UpdateHistoryPersonilRequest;
use App\Models\HistoryPersonil;
use Session;

class HistoryPersonilController extends Controller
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
     * @param  \App\Http\Requests\StoreHistoryPersonilRequest  $request
     * @return \Illuminate\Http\Response
     */
    public static function store($idpersonilpengirim, $status, $jumlah, $keterangan, $idpersonilpenerima)
    {
        HistoryPersonil::create([
            'idperusahaan' => Session::get('idperusahaan'),
            'idpersonilpengirim' => $idpersonilpengirim,
            'satatus' => "kirim",
            'jumlah' => $jumlah,
            'keterangan' => $keterangan,
            'idpersonilpenerima' => $idpersonilpenerima,
        ]);

        // if($post){
        //     return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        // }else{
        //     return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\HistoryPersonil  $historyPersonil
     * @return \Illuminate\Http\Response
     */
    public function show(HistoryPersonil $historyPersonil)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\HistoryPersonil  $historyPersonil
     * @return \Illuminate\Http\Response
     */
    public function edit(HistoryPersonil $historyPersonil)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateHistoryPersonilRequest  $request
     * @param  \App\Models\HistoryPersonil  $historyPersonil
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateHistoryPersonilRequest $request, HistoryPersonil $historyPersonil)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\HistoryPersonil  $historyPersonil
     * @return \Illuminate\Http\Response
     */
    public function destroy(HistoryPersonil $historyPersonil)
    {
        //
    }
}
