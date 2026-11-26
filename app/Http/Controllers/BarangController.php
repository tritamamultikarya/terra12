<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Models\Barang;
use App\Models\Satuan;
use App\Models\KategoriBarang;
use App\Models\BarangMasukKeluar;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class BarangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $data = Barang::
                with('satuan')
                ->with('kategoribarang')
                ->where('idperusahaan', Session::get('idperusahaan'))
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "";
                    if(Session::get('role')=="Gudang"){
                        $btn = $btn.'<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Delete</a>';
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                    }
                    
                    if(Session::get('role')=="Manager Operasional"){
                        $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                    }
                        
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('barang.index');  
    }

    public function datamasukkeluarbarang(Request $request){
        if($request->ajax()){
            $query = BarangMasukKeluar::
                join('barangs', 'barang_masuk_keluars.idbarang', '=', 'barangs.id')
                ->join('satuans', 'barangs.idsatuan', '=', 'satuans.id')
                ->join('personils', 'barang_masuk_keluars.idpersonil', '=', 'personils.id')
                ->join('daerah_projects', 'barang_masuk_keluars.iddaerahproject', '=', 'daerah_projects.id')
                ->where('barangs.idperusahaan', Session::get('idperusahaan'))
                ->where('idbarang', $request->idbarang);

                $data = $query->get([
                    'barang_masuk_keluars.*', 
                    'barangs.nama_barang',
                    'barangs.no_seri',
                    'daerah_projects.nama_daerah',
                    'satuans.nama as nama_satuan',
                    'personils.nama as nama_personil',
                ]);

            return Datatables::of($data)
                ->addIndexColumn()
                // ->addColumn('action', function($row){
                //         // $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                //         $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Batal</a>';
                //         $btn = $btn.' <a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                        
                //         return $btn;
                // })
                // ->rawColumns(['action'])
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $datasatuan = Satuan::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        $datakategoribarang = KategoriBarang::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_kategori','id');

        $datakategoribarang->prepend('Lainnya', "lainnya");
            // array_push($datakategoribarang.toArra, ['id' => 'lainnya', 'nama_kategori' => 'Lainnya']);

        return view('barang.form')
            ->with('datasatuan', $datasatuan)
            ->with('datakategoribarang', $datakategoribarang);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBarangRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBarangRequest $request)
    {
        if($request->kategori_barang=="lainnya"){
            $postdatakategori = KategoriBarang::create([
                'nama_kategori' => $request->nama_barang,
            ]);
        }

        $post = Barang::create(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'nama_barang' => $request->nama_barang, 
            'idkategoribarang' => $request->kategori_barang=="lainnya" ? $postdatakategori->id : $request->kategori_barang, 
            'no_seri' => $request->no_seri, 
            'stok_barang' => $request->stok_barang,
            'stok' => $request->stok_barang,
            'habis_pakai' => $request->jenis,
            'idsatuan' => $request->satuan, 
            'keterangan' => $request->deskripsi,
            'tanggal_kalibrasi' => $this->converttanggal($request->tanggal_kalibrasi),
            'expired_kalibrasi' => $this->converttanggal($request->expired_kalibrasi)
        ]);

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Barang  $barang
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Barang::
            where('id', $id)
            ->get();

        return view('barang.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Barang  $barang
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Barang::
            where('id', $id)
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBarangRequest  $request
     * @param  \App\Models\Barang  $barang
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBarangRequest $request)
    {
        $post = Barang::where('id', $request->id)->update(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'nama_barang' => $request->nama_barang, 
            'idkategoribarang' => $request->kategori_barang, 
            'no_seri' => $request->no_seri, 
            'idsatuan' => $request->satuan, 
            'stok_barang' => $request->stok_barang,
            'stok' => $request->stok_barang,
            'habis_pakai' => $request->jenis, 
            'keterangan' => $request->deskripsi,
            'tanggal_kalibrasi' => $this->converttanggal($request->tanggal_kalibrasi),
            'expired_kalibrasi' => $this->converttanggal($request->expired_kalibrasi)
        ]);

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Barang  $barang
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Barang::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }

    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data['2']."-".$data['1']."-".$data[0];
    }
}
