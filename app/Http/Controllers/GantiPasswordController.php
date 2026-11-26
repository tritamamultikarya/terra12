<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use DataTables;
use Session;

class GantiPasswordController extends Controller
{
    public function index(Request $request)
    {   
        return view('ganti_password.form');    
    }

    public function update(Request $request)
    {   
        // echo Hash::make($request->password_lama);
        if($request->password_baru==$request->ulang_password_baru){
            $data = [
                'email' => Session::get('username'),
                'password' => $request->password_lama,
            ];
    
            if (Auth::Attempt($data)) {
                $customMessages = [
                    'required' => ':attribute masih kosong.',
                ];
        
                $validator = \Validator::make($request->all(), [
                    'password_lama' => 'required',
                    'password_baru' => 'required',
                    'ulang_password_baru' => 'required',
                ], $customMessages);
                
                if ($validator->fails()) {
                    return response()->json(['errors' => $validator->getMessageBag()->toArray()], 422);
                }
            
                if(Session::get('role')=="Perusahaan"){
                    $post = User::where('idperusahaan', Session::get('idperusahaan'))
                        ->where('role', Session::get('role'))
                        // ->where('password', Hash::make($request->password_lama))
                        ->update([
                            'password' => Hash::make($request->password_baru),
                        ]);
                }
    
                if(Session::get('role')=="Admin"){
                    $post = User::where('id', Session::get('idperusahaan'))
                        ->where('role', Session::get('role'))
                        ->where('password', Hash::make($request->password_lama))
                        ->update([
                            'password' => Hash::make($request->password_baru),
                        ]);
                }
                
                if($post){
                    return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
                }else{
                    return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
                }
            }else{
                return response()->json(['success'=>false, 'pesan'=>'Password lama Anda tidak sesuai']);
            }
            
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Password baru tidak sesuai']);
        }
        
    }
}
