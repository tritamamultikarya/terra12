<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth; 
use Illuminate\Support\Facades\Http;
use Yaza\LaravelGoogleDriveStorage\Gdrive;

class ApiUploadReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();
        // echo count($_FILES);
        // print_r($_FILES[0]['path']['tmp_name']);

        $namaperusahaan = $params['nama_perusahaan'];
        $namapekerjaan = $params['nama_pekerjaan'];
        $tanggalreport = $params['tanggal_report'];

        $tmpfile = $_FILES['file']['tmp_name'];
        
        Gdrive::makeDir($namaperusahaan);
        Gdrive::put($namaperusahaan.'/timesheet_'.$namapekerjaan.'_'.$tanggalreport.'.pdf', $tmpfile);

        return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
