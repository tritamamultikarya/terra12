<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Personil;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth; 
use App\Http\Controllers\HistoryPersonilController;
use DB;

class ApiPersonilController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $data = Personil::
            where('id', $params['idpersonil'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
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

    public function kirimfilm()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        DB::beginTransaction();

        $customMessages = [
            'required' => 'Personil Penerima masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'idpersonilpenerima' => 'required',
        ], $customMessages);
        
    
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()->first(), 
                'rc' => '99',
                'success' => false,
                'pesan' => ucwords($validator->errors()->first())." Periksa Kembali"
            ], 422);
        }
        
        $postpersonil = Personil::
            where('id', $params['idpersonil'])
            ->update([
                'saldo_film_pendek' => DB::raw('saldo_film_pendek - '.$params['jumlah_film_pendek']),
                'saldo_film_panjang' => DB::raw('saldo_film_panjang - '.$params['jumlah_film_panjang'])
            ]);
        
        if($postpersonil){
            $post = Personil::
            where('id', $params['idpersonilpenerima'])
            ->update([
                'saldo_film_pendek' => DB::raw('saldo_film_pendek + '.$params['jumlah_film_pendek']),
                'saldo_film_panjang' => DB::raw('saldo_film_panjang + '.$params['jumlah_film_panjang']),
            ]);

            if($post){
                
                HistoryPersonilController::store($params['idpersonil'], 'kirim', ($params['jumlah_film_pendek'] + $params['jumlah_film_panjang']), 'Film Pendek: '.$params['jumlah_film_pendek'].'
Film Panjang: '.$params['jumlah_film_panjang'], $params['idpersonilpenerima']);
                DB::commit();
                return response()->json([
                    'success'=>true, 
                    'pesan'=>'Data berhasil disimpan',
                ]);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
            }
        }else{
            DB::rollback();
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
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

        $data = Personil::get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function showsaldo()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $data = Personil::where('id', $params['idpersonil'])->get();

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
