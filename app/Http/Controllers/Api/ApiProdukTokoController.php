<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProdukToko;
use Tymon\JWTAuth\Facades\JWTAuth; 

class ApiProdukTokoController extends Controller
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

        // $query = ProdukToko::with(['produk' => function ($query) {
        //             $query->select('*');
        //     }])
        //     ->with('kategoriproduk')
        //     ->selectRaw('produks.*')
        //     // ->select('aktif', 'produk.*')
        //     ->where('idtoko', $params['idtoko'])
        //     ->where('idperusahaan', $params['idperusahaan'])
        //     ->where('aktif', true);

        $query = ProdukToko::join("produks", "produk_tokos.idproduk", "=", "produks.id")
            ->join("kategori_produks", "produks.idkategoriproduk", "=", "kategori_produks.id")
            ->where('produk_tokos.idtoko', $params['idtoko'])
            ->where('produk_tokos.idperusahaan', $params['idperusahaan'])
            ->where('produk_tokos.aktif', true);

        if(!empty($params['idkategoriproduk'])){
            $query->where('produks.idkategoriproduk', '=', $params['idkategoriproduk']);
        }

        if(!empty($params['pencarian'])){
            $query->where('produks.nama', 'like', '%'.$params['pencarian'].'%');
        }

        // if(!empty($params['idkategoriproduk'])){
        //     $query->whereHas('produk', function($subquery) use ($params){
        //         $subquery->where('idkategoriproduk', '=', $params['idkategoriproduk']);
        //     });
        // }

        $data = $query->get(['aktif', 'idtoko', 'produks.*']);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
