<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ApiUserController extends Controller
{
    public function gantipassword(Request $request)
    {
        // $datauser = User::where('idpegawai', $request->idpegawai)
        //     ->where('password', Hash::make($request->passwordlama))
        //     ->first();

            $data = [
                'idpegawai' =>$request->idpegawai,
                'password' => $request->input('passwordlama'),
            ];
    
            // print_r($data);
            // return "tes";
    
            // if (Auth::Attempt($data)) {

        if(Auth::Attempt($data)){
            if($request->passwordbaru==$request->ulangpasswordbaru){
                $post = User::updateOrCreate([
                    'idpegawai' => $request->idpegawai,
                ],
                [
                    'password' => Hash::make($request->passwordbaru), 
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
                'pesan' => 'Password lama salah '.Hash::make($request->passwordlama),
            ]);
        }
        
        
    }
}
