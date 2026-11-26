<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KotakMasuk;
use Tymon\JWTAuth\Facades\JWTAuth; 

class ApiKotakMasukController extends Controller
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
            'idperusahaan' => 'required',
            'idtoko' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid"
            ], 422);
        }

        $data = KotakMasuk::where('idperusahaan', $params['idperusahaan'])
            ->where('idtoko', $params['idtoko'])
            ->orWhereNull('idtoko')
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function countmessage()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'idperusahaan' => 'required',
            'idtoko' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid"
            ], 422);
        }

        $data1 = KotakMasuk::where('idperusahaan', $params['idperusahaan'])
            ->where('idtoko', $params['idtoko'])
            ->where('status', 0);

        $data2 = KotakMasuk::where('idperusahaan', $params['idperusahaan'])
            ->whereNull('idtoko')
            ->where('status', 0)
            ->union($data1)
            ->get();

        $data = $data2;

        return response()->json([
            'success' => true,
            'data' => $data->count(),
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
    public function update()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'idperusahaan' => 'required',
            'idtoko' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid"
            ], 422);
        }

        $post = KotakMasuk::where('idperusahaan', $params['idperusahaan'])
            ->where('idtoko', $params['idtoko'])
            ->orWhereNull('idtoko')
            ->where('id', $params['idkotakmasuk'])
            ->update([
                'status' => 1
            ]);
        
        if($post){
            return response()->json([
                'success'=> true, 
                'pesan'=> 'Data berhasil disimpan',
            ]);

        }else{
            return response()->json([
                'success' => false,
                'pesan'=> 'Data berhasil disimpan',
            ]);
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
}
