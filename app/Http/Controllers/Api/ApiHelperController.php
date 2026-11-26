<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KotakMasuk;
use Tymon\JWTAuth\Facades\JWTAuth; 

class ApiHelperController extends Controller
{
    
    public function urlimage()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'idperusahaan' => 'required',
            'idtoko' => 'required',
            'iduser' => 'required'
        ], $customMessages);
        
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => "Data tidak valid"
            ], 422);
        }

        return response()->json([
            'success' => true,
            'urlimage' => "http://192.168.68.20/posku/public/images/"
        ]);
    }
}
?>