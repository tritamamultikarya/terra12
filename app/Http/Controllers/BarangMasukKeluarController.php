<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangMasukKeluarRequest;
use App\Http\Requests\UpdateBarangMasukKeluarRequest;
use App\Models\BarangMasukKeluar;
use App\Models\Barang;
use App\Models\Personil;
use App\Models\DaerahProject;
use App\Models\KategoriBarang;
use App\Http\Controllers\HistoryPersonilController;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;

class BarangMasukKeluarController extends Controller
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
            $query = BarangMasukKeluar::
                join('barangs', 'barang_masuk_keluars.idbarang', '=', 'barangs.id')
                ->join('satuans', 'barangs.idsatuan', '=', 'satuans.id')
                ->join('personils', 'barang_masuk_keluars.idpersonil', '=', 'personils.id')
                ->join('daerah_projects', 'barang_masuk_keluars.iddaerahproject', '=', 'daerah_projects.id')
                ->where('barang_masuk_keluars.idperusahaan', Session::get('idperusahaan'))
                ->whereDate('barang_masuk_keluars.tanggal', '>=', $this->converttanggal($request->tanggalawal))
                ->whereDate('barang_masuk_keluars.tanggal', '<=', $this->converttanggal($request->tanggalakhir));

                if(!empty($_GET['personil'])){
                    $query->where('barang_masuk_keluars.idpersonil', $_GET['personil']);
                }

                if(!empty($_GET['barang'])){
                    $query->where('barang_masuk_keluars.idbarang', $_GET['barang']);
                }

                if(!empty($_GET['jenis'])){
                    $query->where('barang_masuk_keluars.jenis', $_GET['jenis']);
                }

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
                ->addColumn('action', function($row){
                        // $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Edit" data-target="#modal-xl" class="edit btn btn-primary btn-sm editData">Edit</a>';
                        // $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Delete" class="btn btn-danger btn-sm deleteData">Batal</a>';
                        $btn = '<a href="javascript:void(0)" data-toggle="modal" data-id="'.$row->id.'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-warning btn-sm detailData">Detail</a>';
                        
                        return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        // $vdatabarang = Barang::select("id", "nama_barang", "no_seri")->get();
        // $databarang = array();
        // foreach ($vdatabarang as $vdata) {
        //    $databarang[$vdata['id']] = !empty($vdata['no_seri']) ? $vdata['nama_barang']." | ".$vdata['no_seri'] : $vdata['nama_barang'];
        // }
        
        $databarang = Barang::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_barang','id');

        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        $datakategoribarang = KategoriBarang::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');
        
        return view('barang_masuk_keluar.index')
            ->with('databarang', $databarang)
            ->with('datapersonil', $datapersonil)
            ->with('datakategoribarang', $datakategoribarang);  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $vdatabarang = Barang::select("id", "nama_barang", "no_seri")->get();
        // $databarang = array();
        // foreach ($vdatabarang as $vdata) {
        //    $databarang[$vdata['id']] = !empty($vdata['no_seri']) ? $vdata['nama_barang']." | ".$vdata['no_seri'] : $vdata['nama_barang'];
        // }

        $databarang = Barang::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_barang','id');

        $datapersonil = Personil::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama','id');

        $datadaerah = DaerahProject::
            where('idperusahaan', Session::get('idperusahaan'))
            ->get()
            ->pluck('nama_daerah','id');

        return view('barang_masuk_keluar.form')
            ->with('databarang', $databarang)
            ->with('datapersonil', $datapersonil)
            ->with('datadaerah', $datadaerah);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBarangMasukKeluarRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBarangMasukKeluarRequest $request)
    {
        DB::beginTransaction();

        $jumlah = str_replace(".", "",$request->jumlah);
        $databarang = Barang::where('id', $request->barang)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->first();

        if($request->jenis=="keluar"){
            if($jumlah>$databarang->stok){
                return response()->json(['success'=>false, 'pesan'=>'Stok tidak mencukupi, sisa: '.$databarang->stok]);
            }
        }

        $post = BarangMasukKeluar::create(
        [
            'idperusahaan' => Session::get('idperusahaan'),
            'idbarang' => $request->barang, 
            'idkategoribarang' => $databarang->idkategoribarang,
            'jenis' => $request->jenis,
            'jumlah' => $jumlah,
            'idpersonil' => $request->personil, 
            'iddaerahproject' => $request->daerah_project, 
            'keterangan' => $request->keterangan,
            'tanggal' => $this->converttanggal($request->tanggal)
        ]);

        if($post){
            // if($request->jenis=="masuk"){
            //     DB::update(DB::raw('update barangs set stok_barang = stok_barang+'.$jumlah.', stok=stok+'.$jumlah.' where id='.$request->barang));
            // }

            // if($request->jenis=="kembali"){
            //     DB::update(DB::raw('update barangs set stok=stok+'.$jumlah.' where id='.$request->barang));
            // }

            if($request->jenis=="masuk"){
                // DB::update(DB::raw('update barangs set stok=stok+'.$jumlah.' where id='.$request->barang));
                DB::statement('update barangs set stok=stok+'.$jumlah.' where id='.$request->barang.' and idperusahaan='.Session::get('idperusahaan'));
                if($request->barang=="229" || $request->barang=="231" || $request->barang=="233" || $request->barang=="410" || $request->barang=="412" || $request->barang=="587"){
                    // DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$jumlah.' where id=41'));
                    // DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$jumlah.' where id='.$request->personil));
                    DB::statement('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$jumlah.' where id=41 and idperusahaan='.Session::get('idperusahaan'));
                    DB::statement('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$jumlah.' where id='.$request->personil.' and idperusahaan='.Session::get('idperusahaan'));
                }

                if($request->barang=="230" || $request->barang=="232" || $request->barang=="234" || $request->barang=="411" || $request->barang=="413" || $request->barang=="588"){
                    // DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$jumlah.' where id=41'));
                    // DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$jumlah.' where id='.$request->personil));
                    DB::statement('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$jumlah.' where id=41 and idperusahaan='.Session::get('idperusahaan'));
                    DB::statement('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$jumlah.' where id='.$request->personil.' and idperusahaan='.Session::get('idperusahaan'));
                }
                
            }

            if($request->jenis=="kembali"){
                // DB::update(DB::raw('update barangs set stok=stok+'.$jumlah.' where id='.$request->barang));
                DB::statement('update barangs set stok=stok+'.$jumlah.' where id='.$request->barang.' and idperusahaan='.Session::get('idperusahaan'));

                if($request->barang=="229" || $request->barang=="231" || $request->barang=="233" || $request->barang=="410" || $request->barang=="412" || $request->barang=="587"){
                    // DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$jumlah.' where id=41'));
                    // DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$jumlah.' where id='.$request->personil));
                    DB::statement('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$jumlah.' where id=41 and idperusahaan='.Session::get('idperusahaan'));
                    DB::statement('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$jumlah.' where id='.$request->personil.' and idperusahaan='.Session::get('idperusahaan'));
                    HistoryPersonilController::store('41', 'kembali', $jumlah, 'Kembali Film '.$jumlah, $request->personil);
                }

                if($request->barang=="230" || $request->barang=="232" || $request->barang=="234" || $request->barang=="411" || $request->barang=="413" || $request->barang=="588"){
                    // DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$jumlah.' where id=41'));
                    // DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$jumlah.' where id='.$request->personil));
                    DB::statement('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$jumlah.' where id=41' .' and idperusahaan='.Session::get('idperusahaan'));
                    DB::statement('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$jumlah.' where id='.$request->personil.' and idperusahaan='.Session::get('idperusahaan'));
                    HistoryPersonilController::store('41', 'kembali', $jumlah, 'Kembali Film '.$jumlah, $request->personil);
                }
            }

            if($request->jenis=="keluar"){
                DB::statement('update barangs set stok=stok-'.$jumlah.' where id='.$request->barang);
                // DB::update(DB::raw('update barangs set stok=stok-'.$jumlah.' where id='.$request->barang));
                if($request->barang=="229" || $request->barang=="231" || $request->barang=="233" || $request->barang=="410" || $request->barang=="412" || $request->barang=="587"){
                    // DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$jumlah.' where id=41'));
                    // DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$jumlah.' where id='.$request->personil));
                    DB::statement('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$jumlah.' where id='.$request->personil .' and idperusahaan='.Session::get('idperusahaan'));
                    HistoryPersonilController::store('41', 'kirim', $jumlah, 'Top Up Film '.$jumlah, $request->personil);
                }

                if($request->barang=="230" || $request->barang=="232" || $request->barang=="234" || $request->barang=="411" || $request->barang=="413" || $request->barang=="588"){
                    // DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$jumlah.' where id=41'));
                    // DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$jumlah.' where id='.$request->personil));
                    DB::statement('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$jumlah.' where id='.$request->personil .' and idperusahaan='.Session::get('idperusahaan'));
                    HistoryPersonilController::store('41', 'kirim', $jumlah, 'Top Up Film '.$jumlah, $request->personil);
                }
            }

            DB::commit();
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil disimpan']);
        }else{
            DB::rollback();
            return response()->json(['success'=>false, 'pesan'=>'Data gagal disimpan']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BarangMasukKeluar  $barangMasukKeluar
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = BarangMasukKeluar::
        join('barangs', 'barang_masuk_keluars.idbarang', '=', 'barangs.id')
        ->join('satuans', 'barangs.idsatuan', '=', 'satuans.id')
        ->join('personils', 'barang_masuk_keluars.idpersonil', '=', 'personils.id')
        ->join('daerah_projects', 'barang_masuk_keluars.iddaerahproject', '=', 'daerah_projects.id')
        ->where('barang_masuk_keluars.id', $id)
        ->where('barang_masuk_keluars.idperusahaan', Session::get('idperusahaan'))
        ->get([
            'barang_masuk_keluars.*', 
            'barangs.nama_barang',
            'satuans.nama as nama_satuan',
            'personils.nama as nama_personil',
            'daerah_projects.nama_daerah',
        ]);

        return view('barang_masuk_keluar.show')->with('data', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BarangMasukKeluar  $barangMasukKeluar
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = BarangMasukKeluar::
            where('id', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->get();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBarangMasukKeluarRequest  $request
     * @param  \App\Models\BarangMasukKeluar  $barangMasukKeluar
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBarangMasukKeluarRequest $request)
    {
        $post = BarangMasukKeluar::where('id', $request->id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->update(
            [
                'idbarang' => $request->barang, 
                'jenis' => $request->jenis,
                'jumlah' => $request->jumlah,
                'idpersonil' => $request->personil, 
                'iddaerahproject' => $request->daerah_project, 
                'keterangan' => $request->keterangan,
                'tanggal' => $request->tanggal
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
     * @param  \App\Models\BarangMasukKeluar  $barangMasukKeluar
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        $databarang = BarangMasukKeluar::where('id', $id)
            ->where('idperusahaan', Session::get('idperusahaan'))
            ->first();

        if($databarang->jenis=="masuk"){
            $post = BarangMasukKeluar::find($id)->delete();

            if($post){
                // if($databarang->idbarang=="30" || $databarang->idbarang=="32" || $databarang->idbarang=="34"){
                //     DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$databarang->jumlah.' where id='.$databarang->idpersonil));
                //     DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$databarang->jumlah.' where id=41'));

                // }

                // if($databarang->idbarang=="31" || $databarang->idbarang=="33" || $databarang->idbarang=="35"){
                //     DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$databarang->jumlah.' where id='.$databarang->idpersonil));
                //     DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$databarang->jumlah.' where id=41'));
                // }

                // DB::update(DB::raw('update barangs set stok=stok-'.$databarang->jumlah.' where id='.$databarang->idbarang));
                DB::statement('update barangs set stok_barang = stok_barang-'.$databarang->jumlah.', stok=stok-'.$databarang->jumlah.' where id='.$databarang->idbarang .' and idperusahaan='.Session::get('idperusahaan'));
                DB::commit();
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
            }
        }

        if($databarang->jenis=="keluar"){
            if($databarang->idbarang==229 || $databarang->idbarang==231 || $databarang->idbarang==233 || $databarang->idbarang==410 || $databarang->idbarang==412 || $databarang->idbarang==587){
                DB::statement('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$databarang->jumlah.' where id=41 and idperusahaan='.Session::get('idperusahaan'));
                DB::statement('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$databarang->jumlah.' where id='.$databarang->idpersonil .' and idperusahaan='.Session::get('idperusahaan'));
                HistoryPersonilController::store('41', 'kembali', $databarang->jumlah, 'Kembali Film '.$databarang->jumlah, '41');
            }

            if($databarang->idbarang==230 || $databarang->idbarang==232 || $databarang->idbarang==234 || $databarang->idbarang==411 || $databarang->idbarang==413 || $databarang->idbarang==588){
                DB::statement('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$databarang->jumlah.' where id=41' .' and idperusahaan='.Session::get('idperusahaan'));
                DB::statement('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$databarang->jumlah.' where id='.$databarang->idpersonil .' and idperusahaan='.Session::get('idperusahaan'));
                HistoryPersonilController::store('41', 'kembali', $databarang->jumlah, 'Kembali Film '.$databarang->jumlah, '41');
            }
            
            $post = BarangMasukKeluar::find($id)->delete();

            if($post){
                DB::statement('update barangs set stok=stok+'.$databarang->jumlah.' where id='.$databarang->idbarang .' and idperusahaan='.Session::get('idperusahaan'));

                
                // if($databarang->idbarang=="30" || $databarang->idbarang=="32" || $databarang->idbarang=="34"){
                //     DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$jumlah.' where id=41'));
                // }

                // if($databarang->idbarang=="31" || $databarang->idbarang=="33" || $databarang->idbarang=="35"){
                //     DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$jumlah.' where id=41'));
                // }

                // DB::update(DB::raw('update barangs set stok=stok+'.$databarang->jumlah.' where id='.$databarang->idbarang));
                DB::commit();
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
            }
        }

        if($databarang->jenis=="kembali"){
            $post = BarangMasukKeluar::find($id)->delete();

            if($post){
                DB::statement('update barangs set stok=stok-'.$databarang->jumlah.' where id='.$databarang->idbarang .' and idperusahaan='.Session::get('idperusahaan'));
                if($databarang->idbarang==229 || $databarang->idbarang==231 || $databarang->idbarang==233 || $databarang->idbarang==410 || $databarang->idbarang==412 || $databarang->idbarang==587){
                    DB::statement('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)+'.$databarang->jumlah.' where id=41' .' and idperusahaan='.Session::get('idperusahaan'));
                    DB::statement('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$databarang->jumlah.' where id='.$databarang->idpersonil .' and idperusahaan='.Session::get('idperusahaan'));
                    HistoryPersonilController::store('41', 'kembali', $databarang->jumlah, 'Kembali Film '.$databarang->jumlah, '41');
                }
    
                if($databarang->idbarang==230 || $databarang->idbarang==232 || $databarang->idbarang==234 || $databarang->idbarang==410 || $databarang->idbarang==412 || $databarang->idbarang==588){
                    DB::statement('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)+'.$databarang->jumlah.' where id=41' .' and idperusahaan='.Session::get('idperusahaan'));
                    DB::statement('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$databarang->jumlah.' where id='.$databarang->idpersonil .' and idperusahaan='.Session::get('idperusahaan'));
                    HistoryPersonilController::store('41', 'kembali', $databarang->jumlah, 'Kembali Film '.$databarang->jumlah, '41');
                }
                // if($databarang->idbarang=="30" || $databarang->idbarang=="32" || $databarang->idbarang=="34"){
                //     DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$jumlah.' where id=41'));
                // }

                // if($databarang->idbarang=="31" || $databarang->idbarang=="33" || $databarang->idbarang=="35"){
                //     DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$jumlah.' where id=41'));
                // }

                // DB::update(DB::raw('update barangs set stok=stok+'.$databarang->jumlah.' where id='.$databarang->idbarang));
                // HistoryPersonilController::store('41', 'kirim', $jumlah, 'Kembali Film '.$jumlah.' Sheet', $request->personil);
                DB::commit();
                return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
            }
            
            

        }
    }

    function converttanggal($tanggal){
        $data = explode("-", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }
}
