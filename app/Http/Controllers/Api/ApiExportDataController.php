<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Tymon\JWTAuth\Facades\JWTAuth; 
use DB;

class ApiExportDataController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        DB::beginTransaction();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'kode_transaksi' => 'required',
            'idperusahaan' => 'required',
            'idtoko' => 'required',
            'total_ppn' => 'required',
            'total_bayar' => 'required',
            'sub_total' => 'required',
            // 'nama_pemesan' => 'required',
        ], $customMessages);
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid, periksa kembali"
            ], 422);
        }

        $post = Pesanan::create([
            'kode_transaksi' => $params['kode_transaksi'],
            'idperusahaan' => $params['idperusahaan'],
            'idtoko' => $params['idtoko'],
            'idmetodepembayaran' => $params['idmetodepembayaran'],
            'ppn' => $params['ppn'],
            'idvoucher' => $params['idvoucher'],
            'potongan_voucher' => $params['potongan_voucher'],
            'total_ppn' => $params['total_ppn'],
            'sub_total' => $params['sub_total'],
            'total_bayar' => $params['total_bayar'],
            'keterangan' => $params['keterangan'],
            'status' => $params['status'],
            'pembeli' => $params['nama_pemesan'],
            'tanggal' => $params['tanggal'],
        ]);

        if($post){
            $berhasil = 0;
            $dataproduk = $params['datadetailpesanan'];
            for ($i=0; $i < count($dataproduk); $i++) {
                $postdetailproduk = DetailPesanan::create([
                    'idpesanan' => $post->id,
                    'idproduk' => $dataproduk[$i]->idproduk,
                    'jumlah' => $dataproduk[$i]->jumlah,
                    'harga' => $dataproduk[$i]->harga,
                    'total_harga' => $dataproduk[$i]->total_harga,
                    'keterangan' => $dataproduk[$i]->keterangan,
                    'tanggal' => date('Y-m-d'),
                ]);

                if($postdetailproduk){
                    $berhasil = 1;
                }else{
                    $berhasil = 0;
                    break;
                }
            }

            if($berhasil==1){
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
}
