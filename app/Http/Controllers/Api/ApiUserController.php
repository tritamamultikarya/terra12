<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth; 
use Illuminate\Support\Facades\Hash;
use App\Models\Karyawan;
use App\Models\Personil;
use App\Models\User;
use Auth;

class ApiUserController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth:api', ['except' => ['login', 'gantipassword']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function login()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $credentials = [
            'username' => $params['username'],
            'password' => $params['password'],
        ];
        

        $token = Auth::attempt($credentials);
        if (!$token) {
            return response()->json([
                'success' => false,
                'rc' => '98',
                'message' => 'Username atau password salah',
            ], 401);
        }

        $user = Auth::user();
        if($user->role=="Direktur"){
            $datauser = Karyawan::with('user')
                ->where('id', $user->idkaryawan)
                ->first();

            return response()->json([
                'success' => true,
                'rc' => '00',
                'data' => $datauser,
                'urlimage' => "http://terra-solusindo.com/finance/public/images/"
                // 'authorization' => [
                //     'token' => $token,
                //     'type' => 'bearer',
                // ]
            ]);
        }else if($user->role=="Teknisi"){
            $datauser = Personil::with('user')
                ->where('id', $user->idpersonil)
                ->first();

            return response()->json([
                'success' => true,
                'rc' => '00',
                'data' => $datauser,
                'urlimage' => "http://terra-solusindo.com/finance/public/images/"
                // 'authorization' => [
                //     'token' => $token,
                //     'type' => 'bearer',
                // ]
            ]);
        }else{
            return response()->json([
                'success' => false,
                'rc' => '98',
                'message' => "Anda tidak dapat masuk di aplikasi ini",
            ]);
        }
    }

    public function gantipassword()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $data = [
            'id' => $params['iduser'],
            'password' => $params['passwordlama'],
        ];

        if(Auth::Attempt($data)){
            if($params['passwordbaru']==$params['ulangpasswordbaru']){
                $post = User::updateOrCreate([
                    'id' => $params['iduser'],
                ],
                [
                    'password' => Hash::make($params['passwordbaru']), 
                ]);
                    
                if($post){
                    return response()->json([
                        'success' => true,
                        'pesan' => 'Password berhasil diubah',
                    ]);
                }else{
                    return response()->json([
                        'success' => false,
                        'pesan' => 'Gagal mengubah password',
                    ]);
                }
            }else{
                return response()->json([
                    'success' => false,
                    'pesan' => 'Password tidak sesuai',
                ]);
            }
                
        }else{
            return response()->json([
                'success' => false,
                'pesan' => 'Password lama salah',
            ]);
        }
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
    public function show($id)
    {
        //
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
