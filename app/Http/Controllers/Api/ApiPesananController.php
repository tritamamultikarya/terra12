<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Tymon\JWTAuth\Facades\JWTAuth; 
use DB;

class ApiPesananController extends Controller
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
    public function store()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        // print_r($params['kodetransaksi']);
        
        // print_r(count($params['datadetailpesanan']));

        

        DB::beginTransaction();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'kode_transaksi' => 'required',
            'idperusahaan' => 'required',
            'idtoko' => 'required',
            'metode_pembayaran' => 'required',
            'total_ppn' => 'required',
            'total_bayar' => 'required',
            'sub_total' => 'required',
            'nama_pemesan' => 'required',
        ], $customMessages);
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid, periksa kembali"
            ], 422);
        }

        $cekpesanan = Pesanan::where('kode_transaksi', $params['kode_transaksi'])
            ->where('idperusahaan', $params['idperusahaan'])
            ->where('idtoko', $params['idtoko'])
            ->first();
        
        if(empty($cekpesanan)){
            $post = Pesanan::create([
                'kode_transaksi' => $params['kode_transaksi'],
                'idperusahaan' => $params['idperusahaan'],
                'idtoko' => $params['idtoko'],
                'ppn' => $params['ppn'],
                'idmetodepembayaran' => $params['metode_pembayaran'],
                'idvoucher' => null,
                'potongan_voucher' => 0,
                'total_ppn' => $params['total_ppn'],
                'sub_total' => $params['sub_total'],
                'total_bayar' => $params['total_bayar'],
                'keterangan' => $params['keterangan'],
                'status' => $params['status'],
                'pembeli' => $params['nama_pemesan'],
                'tanggal' => date('Y-m-d H:i:s'),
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
                    $datapesanan = Pesanan::where('kode_transaksi', $params['kode_transaksi'])
                        ->join('detail_pesanans', "pesanans.id", "=", "detail_pesanans.idpesanan")
                        ->join('produks', "detail_pesanans.idproduk", "=", "produks.id")
                        ->where('pesanans.idperusahaan', $params['idperusahaan'])
                        ->where('pesanans.idtoko', $params['idtoko'])
                        ->get([
                            'pesanans.*', 
                            'detail_pesanans.jumlah', 
                            'detail_pesanans.harga', 
                            'detail_pesanans.total_harga', 
                            'detail_pesanans.keterangan',
                            'produks.nama as nama_produk'
                        ]);
                    return response()->json([
                        'success'=>true, 
                        'pesan'=>'Data berhasil disimpan',
                        'data'=> $datapesanan
                    ]);

                }else{
                    DB::rollback();
                    return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
                }
                
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        }else{
            $post = Pesanan::where('kode_transaksi', $params['kode_transaksi'])
                ->where('idperusahaan', $params['idperusahaan'])
                ->where('idtoko', $params['idtoko'])
                ->update([
                    'ppn' => $params['ppn'],
                    'idmetodepembayaran' => $params['metode_pembayaran'],
                    'idvoucher' => null,
                    'potongan_voucher' => 0,
                    'total_ppn' => $params['total_ppn'],
                    'sub_total' => $params['sub_total'],
                    'total_bayar' => $params['total_bayar'],
                    'status' => 'lunas',
                ]);

            if($post){
                DB::commit();
                $datapesanan = Pesanan::where('kode_transaksi', $params['kode_transaksi'])
                    ->join('detail_pesanans', "pesanans.id", "=", "detail_pesanans.idpesanan")
                    ->join('produks', "detail_pesanans.idproduk", "=", "produks.id")
                    ->where('pesanans.idperusahaan', $params['idperusahaan'])
                    ->where('pesanans.idtoko', $params['idtoko'])
                    ->get([
                        'pesanans.*', 
                        'detail_pesanans.jumlah', 
                        'detail_pesanans.harga', 
                        'detail_pesanans.total_harga', 
                        'detail_pesanans.keterangan',
                        'produks.nama as nama_produk'
                    ]);

                return response()->json([
                    'success'=> true, 
                    'pesan'=> 'Data berhasil disimpan',
                    'data'=> $datapesanan,
                ]);

            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        }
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
            // 'tanggal' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid"
            ], 422);
        }

        $data = Pesanan::where('idtoko', $params['idtoko'])
            ->where('idperusahaan', $params['idperusahaan'])
            ->whereDate('tanggal', '>=', $params['tanggalawal'])
            ->whereDate('tanggal', '<=', $params['tanggalakhir'])
            ->orderBy('status', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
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
        ], $customMessages);
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid, periksa kembali"
            ], 422);
        }

        $cekpesanan = Pesanan::where('kode_transaksi', $params['kode_transaksi'])
            ->where('idperusahaan', $params['idperusahaan'])
            ->where('idtoko', $params['idtoko'])
            ->first();

        $totalppn = ($cekpesanan->ppn/100);
        $subtotal = $cekpesanan->sub_total + $params['sub_total'];
        $totalbayar = $subtotal + ($subtotal * $totalppn);
        
        $post = Pesanan::where('kode_transaksi', $params['kode_transaksi'])
            ->where('idperusahaan', $params['idperusahaan'])
            ->where('idtoko', $params['idtoko'])
            ->update([
                'total_ppn' => $totalppn,
                'sub_total' => $subtotal,
                'total_bayar' => $totalbayar,
            ]);

        if($post){
            $berhasil = 0;
            $dataproduk = $params['datadetailpesanan'];

            for ($i=0; $i < count($dataproduk); $i++) {
                $postdetailproduk = DetailPesanan::create([
                    'idpesanan' => $cekpesanan->id,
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
                $datapesanan = Pesanan::where('kode_transaksi', $params['kode_transaksi'])
                    ->join('detail_pesanans', "pesanans.id", "=", "detail_pesanans.idpesanan")
                    ->join('produks', "detail_pesanans.idproduk", "=", "produks.id")
                    ->where('pesanans.idperusahaan', $params['idperusahaan'])
                    ->where('pesanans.idtoko', $params['idtoko'])
                    ->get([
                        'pesanans.*', 
                        'detail_pesanans.jumlah', 
                        'detail_pesanans.harga', 
                        'detail_pesanans.total_harga', 
                        'detail_pesanans.keterangan',
                        'produks.nama as nama_produk'
                    ]);
                return response()->json([
                    'success'=>true, 
                    'pesan'=>'Data berhasil disimpan',
                    'data' => $datapesanan
                ]);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan1']);
            }
        }else{
            DB::rollback();
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan2']);
        }
    }

    public function settlement()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'idperusahaan' => 'required',
            'idtoko' => 'required',
            // 'tanggal' => 'required',
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid"
            ], 422);
        }

        $data = Pesanan::where('idtoko', $params['idtoko'])
            ->where('idperusahaan', $params['idperusahaan'])
            ->whereDate('tanggal', '>=', $params['tanggalawal'])
            ->whereDate('tanggal', '<=', $params['tanggalakhir'])
            ->selectRaw('ifnull(sum(total_bayar), 0) as totalrupiah')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
