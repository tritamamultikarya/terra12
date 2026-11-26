<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DetailPesanan;
use Tymon\JWTAuth\Facades\JWTAuth; 

class ApiDetailPesananController extends Controller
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
            'idpesanan' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid"
            ], 422);
        }

        $data = DetailPesanan::where('idpesanan', $params['idpesanan'])
            ->join("pesanans", "detail_pesanans.idpesanan", "=", "pesanans.id")
            ->join("produks", "detail_pesanans.idproduk", "=", "produks.id")
            ->get([
                'detail_pesanans.id', 
                'detail_pesanans.idpesanan', 
                'detail_pesanans.idproduk', 
                'produks.nama as nama_produk', 
                'produks.foto',
                'detail_pesanans.harga',
                'detail_pesanans.jumlah',
                'detail_pesanans.total_harga',
                'pesanans.total_bayar',
                'pesanans.keterangan as deskripsi',
                'detail_pesanans.keterangan'
            ]);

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

    public function update()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'iddetailpesanan' => 'required',
            'idpesanan' => 'required',
            'idproduk' => 'required',
            'jumlah' => 'required',
            'harga' => 'required',
        ], $customMessages);
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid, periksa kembali"
            ], 422);
        }

        $totalharga = $params['harga'] * $params['jumlah'];

        $post = DetailPesanan::where('id', $params['iddetailpesanan'])
            ->where('idpesanan', $params['idpesanan'])
            ->where('idproduk',  $params['idproduk'])
            ->update([
                'jumlah' => $params['jumlah'],
                'harga' => $params['harga'],
                'total_harga' => $totalharga,
            ]);

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan1']);
        }
    }

    public function updateketerangan()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'idpesanan' => 'required',
            'idproduk' => 'required',
            'keterangan' => 'required',
        ], $customMessages);
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid, periksa kembali"
            ], 422);
        }

        $post = DetailPesanan::where('idpesanan', $params['idpesanan'])
            ->where('idproduk',  $params['idproduk'])
            ->update([
                'keterangan' => $params['keterangan'],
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
    public function destroy()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'iddetailpesanan' => 'required',
            'idpesanan' => 'required',
        ], $customMessages);
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid, periksa kembali"
            ], 422);
        }

        $post = DetailPesanan::where('id', $params['iddetailpesanan'])
            ->where('idpesanan', $params['idpesanan'])
            ->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
