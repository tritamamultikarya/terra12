<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriProdukToko;
use Tymon\JWTAuth\Facades\JWTAuth; 

class ApiKategoriProdukTokoController extends Controller
{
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

        $query = KategoriProdukToko::join('kategori_produks', 'kategori_produk_tokos.idkategoriproduk', '=', 'kategori_produks.id')
            ->where('kategori_produk_tokos.idperusahaan', $params['idperusahaan'])
            ->where('kategori_produk_tokos.idtoko', $params['idtoko'])
            ->where('kategori_produk_tokos.aktif', true);

        $data = $query->get(['kategori_produk_tokos.aktif', 'kategori_produk_tokos.idtoko', 'kategori_produks.*']);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
