<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Perusahaan;
use Session;

class LoginController extends Controller
{
    
    public function index()
    {
        if (Auth::check()) {
            if(Session::get('role')=="Admin" || Session::get('role')=="Perusahaan"){
                return redirect('home');
            }else{
                Session::flash('error', 'Anda tidak bisa login di aplikasi ini!');
                return view('login.index');
            }
        }else{
            return view('login.index');
        }
    }

    public function loginpage()
    {
        return view('login.index');
    }

    public function login(Request $request)
    {
        // print_r($request->has('submit'));
        if($request->has('submit')){
            $data = [
                'username' => $request->input('username'),
                'password' => $request->input('password'),
            ];
    
            // print_r($data);
            // return "tes";
    
            if (Auth::Attempt($data)) {
                $data = Auth::user();
    
                Session::put('username', $data->username);
                Session::put('nama', $data->name);
                Session::put('role', $data->role);
                Session::put('iduser', $data->id);
                Session::put('idperusahaan', $data->idperusahaan);
    
                if($data->role=="Admin"){
                    Session::put('idadmin', $data->id);
                    Session::put('role', $data->role);
                }
    
                return redirect('/home');
    
            }else{
                Session::flash('error', 'Username atau Password Salah');
                return redirect('/');
            }
        }else{
            return redirect('/loginpage');
        }
        
    }

    public function loginapp(Request $request){
        if(Auth::attempt(['email' => $request->input('username'), 'password' => $request->input('password')])){
            $user = Auth::user();
            $success['token'] = $user->createToken('appToken')->accessToken;
            if($user->role=="Pegawai"){
                return response()->json([
                    'success' => true,
                    'token' => $success,
                    'data' => $user,
                ]);
            }else{
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak bisa login di aplikasi ini!',
                    'data' => $user,
                ]);
            }
            
        } else{
            return response()->json([
                'success' => false,
                'message' => 'Invalid Username or Password',
                'data' => ['email' => $request->input('username'), 'password' => $request->input('password')]

            ], 401);
        }
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('/loginpage');
    }
}