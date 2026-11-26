<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDetailFilmProjectRequest;
use App\Http\Requests\UpdateDetailFilmProjectRequest;
use App\Models\DetailFilmProject;
use App\Models\DetailPersonilProject;
use App\Models\Personil;
use Illuminate\Http\Request;
use DataTables;
use Session;
use DB;


class DetailFilmProjectController extends Controller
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
            $data = DetailFilmProject::
                with('project')
                ->with('barang')
                ->with('personil')
                ->with('ambildari')
                ->where('idproject', $_GET['idproject'])
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="'.$row->id.'" data-original-title="Batal" class="btn btn-danger btn-sm deleteDataFilm">Batal</a>';
                        
                        return $btn;
                })
                ->rawColumns(['action'])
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
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDetailFilmProjectRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDetailFilmProjectRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DetailFilmProject  $detailFilmProject
     * @return \Illuminate\Http\Response
     */
    public function show(DetailFilmProject $detailFilmProject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DetailFilmProject  $detailFilmProject
     * @return \Illuminate\Http\Response
     */
    public function edit(DetailFilmProject $detailFilmProject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDetailFilmProjectRequest  $request
     * @param  \App\Models\DetailFilmProject  $detailFilmProject
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDetailFilmProjectRequest $request, DetailFilmProject $detailFilmProject)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DetailFilmProject  $detailFilmProject
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $datadetail = DetailFilmProject::where('id', $id)->first();
        DB::update(DB::raw('update barangs set stok=ifnull(stok,0)+'.($datadetail->produksi+$datadetail->gagal).' where id='.$datadetail->idbarang));
        // if($datadetail->idbarang==30 || $datadetail->idbarang==32 || $datadetail->idbarang==34){
        //     DB::update(DB::raw('update personils set saldo_film_pendek=saldo_film_pendek+'.$datadetail->ambil.' where id='.$datadetail->idambildari));
        //     DB::update(DB::raw('update personils set saldo_film_pendek=ifnull(saldo_film_pendek,0)-'.$datadetail->sisa.' where id='.$datadetail->idpersonil));
        //     if($datadetail->idambildari==41){
        //         DB::update(DB::raw('update barangs set stok=ifnull(stok,0)+'.$datadetail->ambil.' where id='.$datadetail->idbarang));
        //     }
        // }

        // if($datadetail->idbarang==31 || $datadetail->idbarang==33 || $datadetail->idbarang==35){
        //     DB::update(DB::raw('update personils set saldo_film_panjang=saldo_film_panjang+'.$datadetail->ambil.' where id='.$datadetail->idambildari));
        //     DB::update(DB::raw('update personils set saldo_film_panjang=ifnull(saldo_film_panjang,0)-'.$datadetail->sisa.' where id='.$datadetail->idpersonil));
        //     if($datadetail->idambildari==41){
        //         DB::update(DB::raw('update barangs set stok=ifnull(stok,0)+'.$datadetail->ambil.' where id='.$datadetail->idbarang));
        //     }
        // }

        $datadetailpersonil = DetailPersonilProject::where('iddetailfilmproject', $datadetail->id)->get();

        $totalreshoot = round(($datadetail->gagal / count($datadetailpersonil)),1);
        for ($i=0; $i < count($datadetailpersonil); $i++) { 
            DB::update(DB::raw('update personils set reshoot=reshoot-'.$totalreshoot.' where id='.$datadetailpersonil[$i]->idpersonil));
        }

        DetailPersonilProject::where('iddetailfilmproject', $datadetail->id)->delete();
        
        $post = DetailFilmProject::find($id)->delete();

        if($post){
            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }
    }
}
