<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Toko;
use App\Models\Produk;
use App\Models\User;
use App\Models\DetailPesanan;
use App\Models\DaerahPersonil;
use App\Models\DaerahProject;
use Illuminate\Support\Facades\Auth;
use Session;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // print_r(Auth::user());
        // if (!empty(Auth::user())) {
        //     return redirect('/loginpage');
        // }
       
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // $counttransaksi = Pesanan::where('idperusahaan', Session::get('idperusahaan'))
        //     ->whereDate('pesanans.tanggal', '>=', date('Y-m-d'))
        //     ->whereDate('pesanans.tanggal', '<=', date('Y-m-d'))
        //     ->get()
        //     ->count();

        // $counttoko = Toko::where('idperusahaan', Session::get('idperusahaan'))
        //     ->get()
        //     ->count();

        // $countproduk = Produk::where('idperusahaan', Session::get('idperusahaan'))
        //     ->get()
        //     ->count();

        // $countuser = User::where('idperusahaan', Session::get('idperusahaan'))
        //     ->where('role', 'Kasir')
        //     ->get()
        //     ->count();

        // $dataprodukpesanan = DetailPesanan::where('idperusahaan', Session::get('idperusahaan'))
        //     ->selectRaw('
        //         produks.nama as nama_produk, 
        //         count(1) as jumlah_produk
        //     ')
        //     ->join('produks', 'detail_pesanans.idproduk', '=', 'produks.id')
        //     ->groupBy('produks.nama')
        //     ->orderBy('jumlah_produk', 'desc')
        //     ->get();

        // $totalprodukpesanan = 0;
        // foreach ($dataprodukpesanan as $key => $value) {
        //     $totalprodukpesanan += $value->jumlah_produk;
        // }

        // $arr_color = ['bg-success', 'bg-primary', 'bg-warning', 'bg-danger', 'bg-default', 'bg-info'];
        $daerahpersonil = DaerahPersonil::
                with('personil')
                ->with('daerahproject')
                ->get();

        $daerahproject = DaerahProject::get();
        // print_r((Auth::user()));

        return view('home.index')
            ->with('daerahpersonil', $daerahpersonil)
            ->with('daerahproject', $daerahproject);
    }
}
