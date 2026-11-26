<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth; 

class ApiBarangController extends Controller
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

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'jenis_film' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid"
            ], 422);
        }
        
        $data = [];

        if($params['jenis_film']=="pendek"){
            $data = Barang::
            whereIn('id', [229, 231, 233])
            ->get();
        }

        if($params['jenis_film']=="panjang"){
            $data = Barang::
            whereIn('id', [230, 232, 234])
            ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function datasurvey()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();
        
        $data = [];

        $data = Barang::
            where('idkategoribarang', 13)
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
}
