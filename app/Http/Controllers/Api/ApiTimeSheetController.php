<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TimeSheet;
use App\Models\Personil;
use App\Models\ProjectClient;
use App\Models\UrlApi;
use App\Models\PersonilTimesheet;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth; 
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\HistoryPersonilController;
use DB;

class ApiTimeSheetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function store()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        // return response()->json(['success'=>false, 'pesan'=>'Maaf sedang ada perbaikan estimasi 2 hari']);

        DB::beginTransaction();
        
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        if($params['pekerjaan']=="1"){
            $validator = \Validator::make($params, [
                'client' => 'required',
                'project' => 'required',
                'lokasi' => 'required',
                'pekerjaan' => 'required',
                'shift' => 'required',
                'tanggal' => 'required',
                // 'operasional_cost' => 'required',
                // 'kendaraan' => 'required',
                'jenis_film_pendek' => 'required',
                // 'ambil_film_pendek' => 'required',
                // 'produksi_film_pendek' => 'required',
                // 'kembali_film_pendek' => 'required',
                // 'sisa_film_pendek' => 'required',
                'jenis_film_panjang' => 'required',
                // 'ambil_film_panjang' => 'required',
                // 'produksi_film_panjang' => 'required',
                // 'kembali_film_panjang' => 'required',
                // 'sisa_film_panjang' => 'required',
            ], $customMessages);
        } else if($params['pekerjaan']=="2"){
            $validator = \Validator::make($params, [
                'client' => 'required',
                'project' => 'required',
                'lokasi' => 'required',
                'pekerjaan' => 'required',
                'shift' => 'required',
                'tanggal' => 'required',
                // 'operasional_cost' => 'required',
                // 'kendaraan' => 'required',
                // 'ambil_penetrant' => 'required',
                // 'produksi_penetrant' => 'required',
                // 'kembali_penetrant' => 'required',
                // 'ambil_developer' => 'required',
                // 'produksi_developer' => 'required',
                // 'kembali_developer' => 'required',
                // 'ambil_cleaner' => 'required',
                // 'produksi_cleaner' => 'required',
                // 'kembali_cleaner' => 'required',
                // 'sisa_penetrant' => 'required',
                // 'sisa_developer' => 'required',
                // 'sisa_cleaner' => 'required',
            ], $customMessages);
        } else if($params['pekerjaan']=="3"){
            $validator = \Validator::make($params, [
                'client' => 'required',
                'project' => 'required',
                'lokasi' => 'required',
                'pekerjaan' => 'required',
                'shift' => 'required',
                'tanggal' => 'required',
                // 'operasional_cost' => 'required',
                // 'kendaraan' => 'required',
                // 'ambil_white_penetrant' => 'required',
                // 'produksi_white_penetrant' => 'required',
                // 'kembali_white_penetrant' => 'required',
                // 'ambil_black_penetrant' => 'required',
                // 'produksi_black_penetrant' => 'required',
                // 'kembali_black_penetrant' => 'required',
                // 'ambil_cleaner' => 'required',
                // 'produksi_cleaner' => 'required',
                // 'kembali_cleaner' => 'required',
                // 'sisa_white_penetrant' => 'required',
                // 'sisa_black_penetrant' => 'required',
                // 'sisa_cleaner' => 'required',
            ], $customMessages);
        }else{
            $validator = \Validator::make($params, [
                'client' => 'required',
                'project' => 'required',
                'lokasi' => 'required',
                'pekerjaan' => 'required',
                'shift' => 'required',
                'tanggal' => 'required',
                // 'operasional_cost' => 'required',
                // 'kendaraan' => 'required',
                'ambil_lainnya' => 'required',
                'produksi_lainnya' => 'required',
                'kembali_lainnya' => 'required',
            ], $customMessages);
        }
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()->first(), 
                'rc' => '99',
                'success' => false,
                'pesan' => ucwords($validator->errors()->first())." Periksa Kembali"
            ], 422);
        }

        $idproject = $params['project'];

        if($params['project']=="0"){
            $dataproject = ProjectClient::create([
                'nama_project' => $params['nama_project']
            ]);

            $idproject = $dataproject->id;
        }

        $post = TimeSheet::create([
            'idclient' => $this->ifnull($params['client']),
            'idprojectclient' => $this->ifnull($idproject),
            'nama_project' => $this->ifnull($params['nama_project']),
            'iddaerahproject' => $this->ifnull($params['lokasi']),
            'lokasi' => $this->ifnull($params['nama_lokasi']),
            'idpekerjaan' => $this->ifnull($params['pekerjaan']),
            'shift' => $this->ifnull($params['shift']),
            'idfilmpendek' => $this->ifnull($params['jenis_film_pendek']),
            'ambil_film_pendek' => $this->cnol($params['ambil_film_pendek']),
            'produksi_film_pendek' => $this->cnol($params['produksi_film_pendek']),
            'kembali_film_pendek' => $this->cnol($params['kembali_film_pendek']),
            'sisa_film_pendek' => $this->cnol($params['sisa_film_pendek']),
            'gagal_film_pendek' => $this->ifnull(($this->cnol($params['ambil_film_pendek']) - $this->cnol($params['produksi_film_pendek']) - $this->cnol($params['kembali_film_pendek']))),
            'idfilmpanjang' => $this->ifnull($params['jenis_film_panjang']),
            'ambil_film_panjang' => $this->cnol($params['ambil_film_panjang']),
            'produksi_film_panjang' => $this->cnol($params['produksi_film_panjang']),
            'kembali_film_panjang' => $this->cnol($params['kembali_film_panjang']),
            'sisa_film_panjang' => $this->cnol($params['sisa_film_panjang']),
            'gagal_film_panjang' => $this->ifnull($this->cnol($params['ambil_film_panjang']) - $this->cnol($params['produksi_film_panjang']) - $this->cnol($params['kembali_film_panjang'])),
            'ambil_penetrant' => $this->cnol($params['ambil_penetrant']),
            'produksi_penetrant' => $this->cnol($params['produksi_penetrant']),
            'kembali_penetrant' => $this->cnol($params['kembali_penetrant']),
            'ambil_developer' => $this->cnol($params['ambil_developer']),
            'produksi_developer' => $this->cnol($params['produksi_developer']),
            'kembali_developer' => $this->cnol($params['kembali_developer']),
            'ambil_cleaner' => $this->cnol($params['ambil_cleaner']),
            'produksi_cleaner' => $this->cnol($params['produksi_cleaner']),
            'kembali_cleaner' => $this->cnol($params['kembali_cleaner']),
            'sisa_penetrant' => $this->cnol($params['sisa_penetrant']),
            'sisa_developer' => $this->cnol($params['sisa_developer']),
            'sisa_cleaner' => $this->cnol($params['sisa_cleaner']),
            'ambil_white_penetrant' => $this->cnol($params['ambil_white_penetrant']),
            'produksi_white_penetrant' => $this->cnol($params['produksi_white_penetrant']),
            'kembali_white_penetrant' => $this->cnol($params['kembali_white_penetrant']),
            'ambil_black_penetrant' => $this->cnol($params['ambil_black_penetrant']),
            'produksi_black_penetrant' => $this->cnol($params['produksi_black_penetrant']),
            'kembali_black_penetrant' => $this->cnol($params['kembali_black_penetrant']),
            'sisa_white_penetrant' => $this->cnol($params['sisa_white_penetrant']),
            'sisa_black_penetrant' => $this->cnol($params['sisa_black_penetrant']),
            'ambil_lainnya' => $this->ifnull($params['ambil_lainnya']),
            'produksi_lainnya' => $this->ifnull($params['produksi_lainnya']),
            'kembali_lainnya' => $this->ifnull($params['kembali_lainnya']),
            'operasional_cost' => $this->ifnull($params['operasional_cost'])!=null?str_replace(".", "", $this->ifnull($params['operasional_cost'])):0,
            'kendaraan' => $this->ifnull($params['kendaraan']),
            'keterangan' => $this->ifnull($params['keterangan']),
            'status' => $this->ifnull($params['status']),
            'tanggal' => $this->converttanggal($params['tanggal']),
            'idpersonil' => $params['idpersonil'],
            // 'idisotop' => $params['kamera']??null,
            // 'idsurvey' => $params['survey']
            'idisotop' => null,
            'idsurvey' => null
        ]);

        // print_r($this->converttanggal($params['tanggal']));

        if($post){

            $berhasil = 0;
            $datapersonil = $params['personil[]'];
            for ($i=0; $i < count($datapersonil); $i++) {
                $postpersonil = PersonilTimesheet::create([
                    'idtimesheet' => $post->id,
                    'idpersonil' => $datapersonil[$i],
                ]);

                if($postpersonil){
                    $berhasil = 1;
                }else{
                    $berhasil = 0;
                    break;
                }
            }

            if($berhasil==1){
                $pesankewa = "";
                if($params['pekerjaan']=="1"){
                    $pesankewa = $this->formatRT($post->id, "");
                }else if($params['pekerjaan']=="2"){
                    $pesankewa = $this->formatPT($post->id, "");
                }else if($params['pekerjaan']=="3"){
                    $pesankewa = $this->formatMT($post->id, "");
                }else{
                    $pesankewa = $this->formatLainnya($post->id, "");
                }

                $dataurl = UrlApi::where('id', '1')
                    ->where('jenis', 'wa')
                    ->first();
                
                // $datawa = array();
                $postwa = Http::post("https://wapisender.id/api/message/send", [
                    'api_key' => "tlsJMfglbWFelbdXLjUBx8fN9rw6MXWam9FImz2JNpb7RvFh49SOfxtyqnBO",
                    'device_key' => 'WAPI-WOSCBB',
                    'group' => '628989947251-1555941132@g.us',
                    // 'group_id' => 'BRGOYY',
                    'message' => $pesankewa
                ]);

                // $postwa = Http::post($dataurl->url."/api", [
                //     'pesan' => $pesankewa,
                //     'key' => 'T3rr454mudr4007',
                //     // 'to' => '6282366187958@c.us'
                //     'to' => '628989947251-1555941132@g.us'
                // ]);

                // $datawa = json_decode($postwa->getBody()->getContents());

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

    public function store2()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        // return response()->json(['success'=>false, 'pesan'=>'Maaf sedang ada perbaikan estimasi 2 hari']);

        DB::beginTransaction();
        // $datapersonil = array();
        $datapersonil = Personil::
            where('id', $params['idpersonil'])
            ->first();
        
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        if($params['pekerjaan']=="1"){
            $validator = \Validator::make($params, [
                'client' => 'required',
                'project' => 'required',
                'lokasi' => 'required',
                'pekerjaan' => 'required',
                'shift' => 'required',
                'tanggal' => 'required',
                // 'operasional_cost' => 'required',
                // 'kendaraan' => 'required',
                'jenis_film_pendek' => 'required',
                // 'ambil_film_pendek' => 'required',
                // 'produksi_film_pendek' => 'required',
                // 'kembali_film_pendek' => 'required',
                // 'sisa_film_pendek' => 'required',
                'jenis_film_panjang' => 'required',
                // 'ambil_film_panjang' => 'required',
                // 'produksi_film_panjang' => 'required',
                // 'kembali_film_panjang' => 'required',
                // 'sisa_film_panjang' => 'required',
            ], $customMessages);

            if($params['produksi_film_pendek']>0){
                if($datapersonil->saldo_film_pendek < $params['produksi_film_pendek']){
                    return response()->json([
                        'success'=> false, 
                        'pesan'=> 'Saldo film pendek tidak mencukupi',
                    ]);
                }
            }

            if($params['produksi_film_panjang']>0){
                if($datapersonil->saldo_film_panjang < $params['produksi_film_panjang']){
                    return response()->json([
                        'success'=> false, 
                        'pesan'=> 'Saldo film panjang tidak mencukupi',
                    ]);
                }
            }
        
        } else if($params['pekerjaan']=="2"){
            $validator = \Validator::make($params, [
                'client' => 'required',
                'project' => 'required',
                'lokasi' => 'required',
                'pekerjaan' => 'required',
                'shift' => 'required',
                'tanggal' => 'required',
                // 'operasional_cost' => 'required',
                // 'kendaraan' => 'required',
                // 'ambil_penetrant' => 'required',
                // 'produksi_penetrant' => 'required',
                // 'kembali_penetrant' => 'required',
                // 'ambil_developer' => 'required',
                // 'produksi_developer' => 'required',
                // 'kembali_developer' => 'required',
                // 'ambil_cleaner' => 'required',
                // 'produksi_cleaner' => 'required',
                // 'kembali_cleaner' => 'required',
                // 'sisa_penetrant' => 'required',
                // 'sisa_developer' => 'required',
                // 'sisa_cleaner' => 'required',
            ], $customMessages);
        } else if($params['pekerjaan']=="3"){
            $validator = \Validator::make($params, [
                'client' => 'required',
                'project' => 'required',
                'lokasi' => 'required',
                'pekerjaan' => 'required',
                'shift' => 'required',
                'tanggal' => 'required',
                // 'operasional_cost' => 'required',
                // 'kendaraan' => 'required',
                // 'ambil_white_penetrant' => 'required',
                // 'produksi_white_penetrant' => 'required',
                // 'kembali_white_penetrant' => 'required',
                // 'ambil_black_penetrant' => 'required',
                // 'produksi_black_penetrant' => 'required',
                // 'kembali_black_penetrant' => 'required',
                // 'ambil_cleaner' => 'required',
                // 'produksi_cleaner' => 'required',
                // 'kembali_cleaner' => 'required',
                // 'sisa_white_penetrant' => 'required',
                // 'sisa_black_penetrant' => 'required',
                // 'sisa_cleaner' => 'required',
            ], $customMessages);
        }else{
            $validator = \Validator::make($params, [
                'client' => 'required',
                'project' => 'required',
                'lokasi' => 'required',
                'pekerjaan' => 'required',
                'shift' => 'required',
                'tanggal' => 'required',
                // 'operasional_cost' => 'required',
                // 'kendaraan' => 'required',
                'ambil_lainnya' => 'required',
                'produksi_lainnya' => 'required',
                'kembali_lainnya' => 'required',
            ], $customMessages);
        }
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()->first(), 
                'rc' => '99',
                'success' => false,
                'pesan' => ucwords($validator->errors()->first())." Periksa Kembali"
            ], 422);
        }

        $idproject = $params['project'];

        if($params['project']=="0"){
            $dataproject = ProjectClient::create([
                'nama_project' => $params['nama_project']
            ]);

            $idproject = $dataproject->id;
        }

        $post = TimeSheet::create([
            'idclient' => $this->ifnull($params['client']),
            'idprojectclient' => $this->ifnull($idproject),
            'nama_project' => $this->ifnull($params['nama_project']),
            'iddaerahproject' => $this->ifnull($params['lokasi']),
            'lokasi' => $this->ifnull($params['nama_lokasi']),
            'idpekerjaan' => $this->ifnull($params['pekerjaan']),
            'shift' => $this->ifnull($params['shift']),
            'idfilmpendek' => $this->ifnull($params['jenis_film_pendek']),
            'ambil_film_pendek' => $this->cnol($datapersonil->saldo_film_pendek),
            'produksi_film_pendek' => $this->cnol($params['produksi_film_pendek']),
            'kembali_film_pendek' => $this->cnol($datapersonil->saldo_film_pendek) - $this->cnol($params['produksi_film_pendek']),
            'sisa_film_pendek' => $this->cnol($params['sisa_film_pendek']),
            'gagal_film_pendek' => $this->ifnull(((int)$this->cnol($datapersonil->saldo_film_pendek) - (int)$this->cnol($params['produksi_film_pendek']) - (int)$this->cnol($datapersonil->saldo_film_pendek - (int)$params['produksi_film_pendek']))),
            'idfilmpanjang' => $this->ifnull($params['jenis_film_panjang']),
            'ambil_film_panjang' => $this->cnol($datapersonil->saldo_film_panjang),
            'produksi_film_panjang' => $this->cnol($params['produksi_film_panjang']),
            'kembali_film_panjang' => ((int)$this->cnol($datapersonil->saldo_film_panjang) - (int)$this->cnol($params['produksi_film_panjang'])),
            'sisa_film_panjang' => $this->cnol($params['sisa_film_panjang']),
            'gagal_film_panjang' => $this->ifnull((int)$this->cnol($datapersonil->saldo_film_panjang) - (int)$this->cnol($params['produksi_film_panjang']) - (int)$this->cnol($datapersonil->saldo_film_panjang - (int)$params['produksi_film_panjang'])),
            'ambil_penetrant' => $this->cnol($params['ambil_penetrant']),
            'produksi_penetrant' => $this->cnol($params['produksi_penetrant']),
            'kembali_penetrant' => $this->cnol($params['kembali_penetrant']),
            'ambil_developer' => $this->cnol($params['ambil_developer']),
            'produksi_developer' => $this->cnol($params['produksi_developer']),
            'kembali_developer' => $this->cnol($params['kembali_developer']),
            'ambil_cleaner' => $this->cnol($params['ambil_cleaner']),
            'produksi_cleaner' => $this->cnol($params['produksi_cleaner']),
            'kembali_cleaner' => $this->cnol($params['kembali_cleaner']),
            'sisa_penetrant' => $this->cnol($params['sisa_penetrant']),
            'sisa_developer' => $this->cnol($params['sisa_developer']),
            'sisa_cleaner' => $this->cnol($params['sisa_cleaner']),
            'ambil_white_penetrant' => $this->cnol($params['ambil_white_penetrant']),
            'produksi_white_penetrant' => $this->cnol($params['produksi_white_penetrant']),
            'kembali_white_penetrant' => $this->cnol($params['kembali_white_penetrant']),
            'ambil_black_penetrant' => $this->cnol($params['ambil_black_penetrant']),
            'produksi_black_penetrant' => $this->cnol($params['produksi_black_penetrant']),
            'kembali_black_penetrant' => $this->cnol($params['kembali_black_penetrant']),
            'sisa_white_penetrant' => $this->cnol($params['sisa_white_penetrant']),
            'sisa_black_penetrant' => $this->cnol($params['sisa_black_penetrant']),
            'ambil_lainnya' => $this->ifnull($params['ambil_lainnya']),
            'produksi_lainnya' => $this->ifnull($params['produksi_lainnya']),
            'kembali_lainnya' => $this->ifnull($params['kembali_lainnya']),
            'operasional_cost' => $this->ifnull($params['operasional_cost'])!=null?str_replace(".", "", $this->ifnull($params['operasional_cost'])):0,
            'kendaraan' => $this->ifnull($params['kendaraan']),
            'keterangan' => $this->ifnull($params['keterangan']),
            'status' => $this->ifnull($params['status']),
            'tanggal' => $this->converttanggal($params['tanggal']),
            'idpersonil' => $params['idpersonil'],
            // 'idisotop' => $params['kamera'],
            // 'idsurvey' => $params['survey']
            'idisotop' => null,
            'idsurvey' => null
        ]);

        // print_r($this->converttanggal($params['tanggal']));

        if($post){

            $berhasil = 0;
            $datapersonil = $params['personil[]'];
            for ($i=0; $i < count($datapersonil); $i++) {
                $postpersonil = PersonilTimesheet::create([
                    'idtimesheet' => $post->id,
                    'idpersonil' => $datapersonil[$i],
                ]);

                if($postpersonil){
                    $berhasil = 1;
                }else{
                    $berhasil = 0;
                    break;
                }
            }

            if($berhasil==1){
                if($params['pekerjaan']=="1"){
                    $postpersonil = Personil::
                        where('id', $params['idpersonil'])
                        ->update([
                            'saldo_film_pendek' => DB::raw('saldo_film_pendek - '.$this->cnol($params['produksi_film_pendek'])),
                            'saldo_film_panjang' => DB::raw('saldo_film_panjang - '.$this->cnol($params['produksi_film_panjang']))
                        ]);
                }
                
                $pesankewa = "";
                if($params['pekerjaan']=="1"){
                    $pesankewa = $this->formatRT($post->id, "");
                }else if($params['pekerjaan']=="2"){
                    $pesankewa = $this->formatPT($post->id, "");
                }else if($params['pekerjaan']=="3"){
                    $pesankewa = $this->formatMT($post->id, "");
                }else{
                    $pesankewa = $this->formatLainnya($post->id, "");
                }

                $dataurl = UrlApi::where('id', '1')
                    ->where('jenis', 'wa')
                    ->first();

                $postwa = Http::post("https://wapisender.id/api/message/send", [
                    'api_key' => "tlsJMfglbWFelbdXLjUBx8fN9rw6MXWam9FImz2JNpb7RvFh49SOfxtyqnBO",
                    'device_key' => 'WAPI-WOSCBB',
                    'group' => '628989947251-1555941132@g.us',
                    // 'group_id' => 'BRGOYY',
                    'message' => $pesankewa
                ]);

                // $postwa = Http::post($dataurl->url."/api", [
                //     'pesan' => $pesankewa,
                //     'key' => 'T3rr454mudr4007',
                //     // 'to' => '6282366187958@c.us'
                //     'to' => '628989947251-1555941132@g.us'
                // ]);

                // $datawa = json_decode($postwa->getBody()->getContents());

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

    public function uploadreport()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();


        // print_r($_FILES['image']['tmp_name']);
        // $validator = \Validator::make($request->all(), [
        //     'file' => 'required|mimes:pdf|max:2048',
        // ]);

        // if($validator->fails()) {
        //     return response()->json([
        //         'errors' => $validator->errors()->first(), 
        //         'rc' => '99',
        //         'success' => false,
        //         'pesan' => ucwords($validator->errors()->first())." Periksa Kembali"
        //     ], 422);
        // }

        // if ($request->hasFile('file')) {
        //     $file = $request->file('file');
        //     $filename = time().'.'.$file->getClientOriginalExtension();
        //     $file->move(public_path('uploads'), $filename);

        //     return response()->json([
        //         'success'=>true, 
        //         'pesan'=>'File berhasil diupload',
        //         'filename' => $filename
        //     ]);
        // } else {
        //     return response()->json(['success'=>false, 'pesan'=>'File gagal diupload']);
        // }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showold()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();
        $jumlahbaris = 20;

        $querycount = PersonilTimesheet::
            with('timesheet')
            ->where('idpersonil', $params['idpersonil']);

        if(!empty($params['tanggalawal'])){
            $tglawal = $params['tanggalawal'];
            $tglakhir = $params['tanggalakhir'];

            $querycount->whereHas('timesheet', function ($query) use ($tglawal, $tglakhir) {
                return $query->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
                ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir))
                ->where('status', 'disetujui');
            });
        }

        $datacount = $querycount->get()->count();

        $idpersonil = $params['idpersonil'];
        $tglawal = $params['tanggalawal'];
        $tglakhir = $params['tanggalakhir'];

        $query = TimeSheet::
            with('personiltimesheet.personil')
            // ->with('timesheet')
            ->with('client')
            ->with('pekerjaan')
            ->with('filmpendek')
            ->with('filmpanjang')
            ->where('idpersonil', $params['idpersonil'])
            ->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
            ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));

        

        // $query = PersonilTimesheet::
        //     // select("personil_timesheets.*")
        //     with('timesheet.personiltimesheet.personil')
        //     // ->with('timesheet')
        //     ->with('timesheet.client')
        //     ->with('timesheet.pekerjaan')
        //     ->with('timesheet.filmpendek')
        //     ->with('timesheet.filmpanjang')
        //     // ->join("time_sheets","personil_timesheets.idtimesheet", "=", "time_sheets.id")
        //     ->rightJoin('time_sheets', function($join) use ($idpersonil) {
        //         $join->on('time_sheets.id', '=', 'personil_timesheets.idtimesheet');
        //         // ->on('time_sheets.idpersonil', '=', "personil_timesheets.idpersonil");
                    
        //     })
        //     ->where('time_sheets.idpersonil', $params['idpersonil']);
            // ->orWhere('personil_timesheets.idpersonil', $idpersonil)
            // ->whereDate('time_sheets.tanggal', '>=', $this->converttanggal2($tglawal))
            // ->whereDate('time_sheets.tanggal', '<=', $this->converttanggal2($tglakhir));

        // $idpersonil = $params['idpersonil'];
        // // $query->whereHas('timesheet', function ($q) use ($idpersonil) {
        // //         return $q->orWhere('idpersonil', '=', $idpersonil);
        // //     });

        // // $query = Timesheet::
        // //     with('timesheet.personiltimesheet.personil')
        // //     // ->with('timesheet')
        // //     ->with('timesheet.client')
        // //     ->with('timesheet.pekerjaan')
        // //     ->with('timesheet.filmpendek')
        // //     ->with('timesheet.filmpanjang')
        // //     ->rightJoin('personil_timesheets', function($join) use ($idpersonil) {
        // //         $join->on('time_sheets.id', '=', 'personil_timesheets.idtimesheet');
                    
        // //     })
        // //     ->where('time_sheets.idpersonil', $params['idpersonil'])
        // //     // ->orWhere('time_sheets.idpersonil', $idpersonil)
        // //     ->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
        // //     ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));

        //     // ->doesntHave('PersonilTimesheet');

        // if(!empty($params['tanggalawal'])){
        //     // $query->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
        //     //  ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));
        //     // $tglawal = $params['tanggalawal'];
        //     // $tglakhir = $params['tanggalakhir'];

        //     // $query->whereHas('timesheet', function ($q) use ($tglawal, $tglakhir) {
        //     //     return $q->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
        //     //     ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));
        //     // });

        //     // $query->whereHas('timesheet', function ($q) use ($tglawal, $tglakhir, $idpersonil) {
        //     //     return $q->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
        //     //     ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));
        //     // });
        // }

        $data = $query
            ->orderBy('id', 'DESC')
            ->offset($params['offset'])
            ->limit($jumlahbaris)
            // ->groupBy(
            //     'personil_timesheets.id', 'idtimesheet', 'personil_timesheets.idpersonil', 'personil_timesheets.created_at', 'personil_timesheets.updated_at', 
            //     'time_sheets.id',
            //     'time_sheets.idclient',
            //     'time_sheets.idprojectclient',
            //     'time_sheets.nama_project',
            //     'time_sheets.iddaerahproject',
            //     'time_sheets.lokasi',
            //     'time_sheets.idpekerjaan',
            //     'time_sheets.shift',
            //     'time_sheets.idfilmpendek',
            //     'time_sheets.ambil_film_pendek',
            //     'time_sheets.produksi_film_pendek',
            //     'time_sheets.kembali_film_pendek',
            //     'time_sheets.sisa_film_pendek',
            //     'time_sheets.gagal_film_pendek',
            //     'time_sheets.idfilmpanjang',
            //     'time_sheets.ambil_film_panjang',
            //     'time_sheets.produksi_film_panjang',
            //     'time_sheets.kembali_film_panjang',
            //     'time_sheets.sisa_film_panjang',
            //     'time_sheets.gagal_film_panjang',
            //     'time_sheets.ambil_penetrant',
            //     'time_sheets.produksi_penetrant',
            //     'time_sheets.kembali_penetrant',
            //     'time_sheets.ambil_developer',
            //     'time_sheets.produksi_developer',
            //     'time_sheets.kembali_developer',
            //     'time_sheets.ambil_cleaner',
            //     'time_sheets.produksi_cleaner',
            //     'time_sheets.kembali_cleaner',
            //     'time_sheets.sisa_penetrant',
            //     'time_sheets.sisa_developer',
            //     'time_sheets.sisa_cleaner',
            //     'time_sheets.ambil_white_penetrant',
            //     'time_sheets.produksi_white_penetrant',
            //     'time_sheets.kembali_white_penetrant',
            //     'time_sheets.ambil_black_penetrant',
            //     'time_sheets.produksi_black_penetrant',
            //     'time_sheets.kembali_black_penetrant',
            //     'time_sheets.sisa_white_penetrant',
            //     'time_sheets.sisa_black_penetrant',
            //     'time_sheets.ambil_lainnya',
            //     'time_sheets.produksi_lainnya',
            //     'time_sheets.kembali_lainnya',
            //     'time_sheets.operasional_cost',
            //     'time_sheets.kendaraan',
            //     'time_sheets.keterangan',
            //     'time_sheets.tanggal',
            //     'time_sheets.status',
            //     'time_sheets.idpersonil',
            //     'time_sheets.created_at',
            //     'time_sheets.updated_at',
            // )
            // ->havingRaw('COUNT(personil_timesheets.idtimesheet) > 1')
            ->get()
            ->toArray();

            // $data=array_map(function($item){
            //     return (array) $item;
            // },$data);

            // $data = $data->unique('id');
            // $data = array_slice($data->values()->all(), 0, 10000, true);
        $datapar = array();
        for ($i=0; $i < count($data) ; $i++) { 
            $datapar[] = array("timesheet" => [$data[$i]]);
        }

        return response()->json([
            'success' => true,
            'jumlahhalaman' => ceil(count($data)/$jumlahbaris),
            'totaltimesheet' => count($data),
            'jumlahbaris' => $jumlahbaris,
            'offset' => $params['offset'],
            'data' => $datapar,
        ]);
    }

    public function show()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();
        $jumlahbaris = 100;

        $querycount = PersonilTimesheet:: 
            with('timesheet')
            ->where('idpersonil', $params['idpersonil']);

        if(!empty($params['tanggalawal'])){
            $tglawal = $params['tanggalawal'];
            $tglakhir = $params['tanggalakhir'];

            $querycount->whereHas('timesheet', function ($query) use ($tglawal, $tglakhir) {
                return $query->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
                ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir))
                ->where('status', 'disetujui');
            });
        }

        $datacount = $querycount->get()->count();

        $idpersonil = $params['idpersonil'];
        $tglawal = $params['tanggalawal'];
        $tglakhir = $params['tanggalakhir'];

        // $query = TimeSheet::
        //     with('personiltimesheet.personil')
        //     // ->with('timesheet')
        //     ->with('client')
        //     ->with('pekerjaan')
        //     ->with('filmpendek')
        //     ->with('filmpanjang')
        //     ->where('idpersonil', $params['idpersonil'])
        //     ->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
        //     ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));

        $query = PersonilTimesheet::
            with('personil')
            ->with('timesheet')
            ->with('timesheet.client')
            ->with('timesheet.pekerjaan')
            ->with('timesheet.kamera')
            ->with('timesheet.survey')
            ->with('timesheet.personiltimesheet.personil')
            ->join('time_sheets', 'personil_timesheets.idtimesheet', '=', 'time_sheets.id')
            ->where('personil_timesheets.idpersonil', $params['idpersonil'])
            // ->where('time_sheets.status', 'disetujui')
            ->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
            ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));


        // $query = PersonilTimesheet::
        //     // select("personil_timesheets.*")
        //     with('timesheet.personiltimesheet.personil')
        //     // ->with('timesheet')
        //     ->with('timesheet.client')
        //     ->with('timesheet.pekerjaan')
        //     ->with('timesheet.filmpendek')
        //     ->with('timesheet.filmpanjang')
        //     // ->join("time_sheets","personil_timesheets.idtimesheet", "=", "time_sheets.id")
        //     ->rightJoin('time_sheets', function($join) use ($idpersonil) {
        //         $join->on('time_sheets.id', '=', 'personil_timesheets.idtimesheet');
        //         // ->on('time_sheets.idpersonil', '=', "personil_timesheets.idpersonil");
                    
        //     })
        //     ->where('time_sheets.idpersonil', $params['idpersonil']);
            // ->orWhere('personil_timesheets.idpersonil', $idpersonil)
            // ->whereDate('time_sheets.tanggal', '>=', $this->converttanggal2($tglawal))
            // ->whereDate('time_sheets.tanggal', '<=', $this->converttanggal2($tglakhir));

        // $idpersonil = $params['idpersonil'];
        // // $query->whereHas('timesheet', function ($q) use ($idpersonil) {
        // //         return $q->orWhere('idpersonil', '=', $idpersonil);
        // //     });

        // // $query = Timesheet::
        // //     with('timesheet.personiltimesheet.personil')
        // //     // ->with('timesheet')
        // //     ->with('timesheet.client')
        // //     ->with('timesheet.pekerjaan')
        // //     ->with('timesheet.filmpendek')
        // //     ->with('timesheet.filmpanjang')
        // //     ->rightJoin('personil_timesheets', function($join) use ($idpersonil) {
        // //         $join->on('time_sheets.id', '=', 'personil_timesheets.idtimesheet');
                    
        // //     })
        // //     ->where('time_sheets.idpersonil', $params['idpersonil'])
        // //     // ->orWhere('time_sheets.idpersonil', $idpersonil)
        // //     ->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
        // //     ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));

        //     // ->doesntHave('PersonilTimesheet');

        // if(!empty($params['tanggalawal'])){
        //     // $query->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
        //     //  ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));
        //     // $tglawal = $params['tanggalawal'];
        //     // $tglakhir = $params['tanggalakhir'];

        //     // $query->whereHas('timesheet', function ($q) use ($tglawal, $tglakhir) {
        //     //     return $q->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
        //     //     ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));
        //     // });

        //     // $query->whereHas('timesheet', function ($q) use ($tglawal, $tglakhir, $idpersonil) {
        //     //     return $q->whereDate('tanggal', '>=', $this->converttanggal2($tglawal))
        //     //     ->whereDate('tanggal', '<=', $this->converttanggal2($tglakhir));
        //     // });
        // }

        $data = $query
            ->orderBy('time_sheets.id', 'DESC')
            ->offset($params['offset'])
            ->limit($jumlahbaris)
            // ->groupBy(
            //     'personil_timesheets.id', 'idtimesheet', 'personil_timesheets.idpersonil', 'personil_timesheets.created_at', 'personil_timesheets.updated_at', 
            //     'time_sheets.id',
            //     'time_sheets.idclient',
            //     'time_sheets.idprojectclient',
            //     'time_sheets.nama_project',
            //     'time_sheets.iddaerahproject',
            //     'time_sheets.lokasi',
            //     'time_sheets.idpekerjaan',
            //     'time_sheets.shift',
            //     'time_sheets.idfilmpendek',
            //     'time_sheets.ambil_film_pendek',
            //     'time_sheets.produksi_film_pendek',
            //     'time_sheets.kembali_film_pendek',
            //     'time_sheets.sisa_film_pendek',
            //     'time_sheets.gagal_film_pendek',
            //     'time_sheets.idfilmpanjang',
            //     'time_sheets.ambil_film_panjang',
            //     'time_sheets.produksi_film_panjang',
            //     'time_sheets.kembali_film_panjang',
            //     'time_sheets.sisa_film_panjang',
            //     'time_sheets.gagal_film_panjang',
            //     'time_sheets.ambil_penetrant',
            //     'time_sheets.produksi_penetrant',
            //     'time_sheets.kembali_penetrant',
            //     'time_sheets.ambil_developer',
            //     'time_sheets.produksi_developer',
            //     'time_sheets.kembali_developer',
            //     'time_sheets.ambil_cleaner',
            //     'time_sheets.produksi_cleaner',
            //     'time_sheets.kembali_cleaner',
            //     'time_sheets.sisa_penetrant',
            //     'time_sheets.sisa_developer',
            //     'time_sheets.sisa_cleaner',
            //     'time_sheets.ambil_white_penetrant',
            //     'time_sheets.produksi_white_penetrant',
            //     'time_sheets.kembali_white_penetrant',
            //     'time_sheets.ambil_black_penetrant',
            //     'time_sheets.produksi_black_penetrant',
            //     'time_sheets.kembali_black_penetrant',
            //     'time_sheets.sisa_white_penetrant',
            //     'time_sheets.sisa_black_penetrant',
            //     'time_sheets.ambil_lainnya',
            //     'time_sheets.produksi_lainnya',
            //     'time_sheets.kembali_lainnya',
            //     'time_sheets.operasional_cost',
            //     'time_sheets.kendaraan',
            //     'time_sheets.keterangan',
            //     'time_sheets.tanggal',
            //     'time_sheets.status',
            //     'time_sheets.idpersonil',
            //     'time_sheets.created_at',
            //     'time_sheets.updated_at',
            // )
            // ->havingRaw('COUNT(personil_timesheets.idtimesheet) > 1')
            ->get()
            ->toArray();

            // $data=array_map(function($item){
            //     return (array) $item;
            // },$data);

            // $data = $data->unique('id');
            // $data = array_slice($data->values()->all(), 0, 10000, true);
        $datapar = array();
        for ($i=0; $i < count($data) ; $i++) { 
            $datapar[] = array("timesheet" => [$data[$i]]);
        }

        return response()->json([
            'success' => true,
            'jumlahhalaman' => ceil(count($data)/$jumlahbaris),
            'totaltimesheet' => $datacount,
            'jumlahbaris' => $jumlahbaris,
            'offset' => $params['offset'],
            'data' => $data,
        ]);
    }

    public function datatimesheet()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $query = PersonilTimesheet::
            with('personil')
            ->with('timesheet')
            ->with('timesheet.client')
            ->with('timesheet.pekerjaan')
            ->with('timesheet.kamera')
            ->with('timesheet.survey')
            ->with('timesheet.personiltimesheet.personil')
            ->join('time_sheets', 'personil_timesheets.idtimesheet', '=', 'time_sheets.id')
            ->where('personil_timesheets.idpersonil', $params['idpersonil'])
            ->where('time_sheets.id', $params['idtimesheet']);
        
        $data = $query
            ->orderBy('time_sheets.id', 'DESC')
            ->get()
            ->toArray();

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
    public function edit()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $data = TimeSheet::
            with('personiltimesheet.personil')
            ->with('client')
            
            ->with('project')
            ->with('pekerjaan')
            ->with('filmpendek')
            ->with('filmpanjang')
            ->with('kamera')
            ->with('survey')
            ->where('id', $params['id'])
            ->first()
            ->toArray();

            array_walk_recursive($data, function(&$item){
                $item = strval($item);
            });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $produksifilmpendek = 0;
        $produksifilmpanjang = 0;

        DB::beginTransaction();
        
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'client' => 'required',
            'nama_project' => 'required',
            'lokasi' => 'required',
            'pekerjaan' => 'required',
        ], $customMessages);
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => ucwords($validator->errors()->first())." Periksa Kembali"
            ], 422);
        }


        $idproject = $params['project'];

        if($params['project']=="0"){
            $dataproject = ProjectClient::create([
                'nama_project' => $params['nama_project']
            ]);

            $idproject = $dataproject->id;
        }

        $datapersonil = Personil::
                where('id', $params['idpersonil'])
                ->first();

        if($params['pekerjaan']=="1"){
            // $datapersonil = Personil::
            //     where('id', $params['idpersonil'])
            //     ->first();

            $datatimesheet = TimeSheet::where('id', $params['id'])->first();
            $produksifilmpendek = $datatimesheet->produksi_film_pendek;
            $produksifilmpanjang = $datatimesheet->produksi_film_panjang;
        }

        $post = TimeSheet::where('id', $params['id'])->update([
            'idclient' => $this->ifnull($params['client']),
            'idprojectclient' => $this->ifnull($idproject),
            'nama_project' => $this->ifnull($params['nama_project']),
            'iddaerahproject' => $this->ifnull($params['lokasi']),
            'lokasi' => $this->ifnull($params['nama_lokasi']),
            'idpekerjaan' => $this->ifnull($params['pekerjaan']),
            'shift' => $this->ifnull($params['shift']),
            'idfilmpendek' => $this->ifnull($params['jenis_film_pendek']),
            'ambil_film_pendek' => $this->cnol($datapersonil->saldo_film_pendek) + $this->cnol($produksifilmpendek),
            'produksi_film_pendek' => $this->cnol($params['produksi_film_pendek']),
            'kembali_film_pendek' => $this->cnol($datapersonil->saldo_film_pendek) + $this->cnol($produksifilmpendek) - $this->cnol($params['produksi_film_pendek']),
            'sisa_film_pendek' => $this->cnol($params['sisa_film_pendek']),
            'gagal_film_pendek' => $this->ifnull(($this->cnol($params['ambil_film_pendek']) - $this->cnol($params['produksi_film_pendek']) - $this->cnol($params['kembali_film_pendek']))),
            'idfilmpanjang' => $this->ifnull($params['jenis_film_panjang']),
            'ambil_film_panjang' => $this->cnol($datapersonil->saldo_film_panjang) + $this->cnol($produksifilmpanjang),
            'produksi_film_panjang' => $this->cnol($params['produksi_film_panjang']),
            'kembali_film_panjang' => $this->cnol($datapersonil->saldo_film_panjang) + $this->cnol($produksifilmpanjang) - $this->cnol($params['produksi_film_panjang']),
            'sisa_film_panjang' => $this->cnol($params['sisa_film_panjang']),
            'gagal_film_panjang' => $this->ifnull($this->cnol($params['ambil_film_panjang']) - $this->cnol($params['produksi_film_panjang']) - $this->cnol($params['kembali_film_panjang'])),
            'ambil_penetrant' => $this->cnol($params['ambil_penetrant']),
            'produksi_penetrant' => $this->cnol($params['produksi_penetrant']),
            'kembali_penetrant' => $this->cnol($params['kembali_penetrant']),
            'ambil_developer' => $this->cnol($params['ambil_developer']),
            'produksi_developer' => $this->cnol($params['produksi_developer']),
            'kembali_developer' => $this->cnol($params['kembali_developer']),
            'ambil_cleaner' => $this->cnol($params['ambil_cleaner']),
            'produksi_cleaner' => $this->cnol($params['produksi_cleaner']),
            'kembali_cleaner' => $this->cnol($params['kembali_cleaner']),
            'sisa_penetrant' => $this->cnol($params['sisa_penetrant']),
            'sisa_developer' => $this->cnol($params['sisa_developer']),
            'sisa_cleaner' => $this->cnol($params['sisa_cleaner']),
            'ambil_white_penetrant' => $this->cnol($params['ambil_white_penetrant']),
            'produksi_white_penetrant' => $this->cnol($params['produksi_white_penetrant']),
            'kembali_white_penetrant' => $this->cnol($params['kembali_white_penetrant']),
            'ambil_black_penetrant' => $this->cnol($params['ambil_black_penetrant']),
            'produksi_black_penetrant' => $this->cnol($params['produksi_black_penetrant']),
            'kembali_black_penetrant' => $this->cnol($params['kembali_black_penetrant']),
            'sisa_white_penetrant' => $this->cnol($params['sisa_white_penetrant']),
            'sisa_black_penetrant' => $this->cnol($params['sisa_black_penetrant']),
            'ambil_lainnya' => $this->ifnull($params['ambil_lainnya']),
            'produksi_lainnya' => $this->ifnull($params['produksi_lainnya']),
            'kembali_lainnya' => $this->ifnull($params['kembali_lainnya']),
            'operasional_cost' => $this->ifnull($params['operasional_cost'])!=null?str_replace(".", "", $this->ifnull($params['operasional_cost'])):0,
            'kendaraan' => $this->ifnull($params['kendaraan']),
            'keterangan' => $this->ifnull($params['keterangan']),
            'status' => "perubahan",
            'tanggal' => $this->converttanggal($params['tanggal']),
            'idpersonil' => $params['idpersonil'],
            'idisotop' => $params['kamera'],
            'idsurvey' => $params['survey']
        ]);

        // print_r($this->converttanggal($params['tanggal']));

        if($post){
            $berhasil = 0;
            $datapersonil = $params['personil[]'];
            

            PersonilTimesheet::where('idtimesheet', $params['id'])->delete();

            for ($i=0; $i < count($datapersonil); $i++) {
                $postpersonil = PersonilTimesheet::create([
                    'idtimesheet' => $params['id'],
                    'idpersonil' => $datapersonil[$i],
                ]);

                if($postpersonil){
                    $berhasil = 1;
                }else{
                    $berhasil = 0;
                    break;
                }
            }

            if($berhasil==1){
                $postpersonil = Personil::
                    where('id', $params['idpersonil'])
                    ->update([
                        'saldo_film_pendek' => DB::raw('(saldo_film_pendek + '.$produksifilmpendek.') - '.$this->cnol($params['produksi_film_pendek'])),
                        'saldo_film_panjang' => DB::raw('(saldo_film_panjang + '.$produksifilmpanjang.') - '.$this->cnol($params['produksi_film_panjang']))
                    ]);

                $pesankewa = "";
                if($params['pekerjaan']=="1"){
                    $pesankewa = $this->formatRT($params['id'], "update");
                }else if($params['pekerjaan']=="2"){
                    $pesankewa = $this->formatPT($params['id'], "update");
                }else if($params['pekerjaan']=="3"){
                    $pesankewa = $this->formatMT($params['id'], "update");
                }else{
                    $pesankewa = $this->formatLainnya($params['id'], "update");
                }

                $dataurl = UrlApi::where('id', '1')
                    ->where('jenis', 'wa')
                    ->first();

                $datawa = array();

               $postwa = Http::post("https://wapisender.id/api/message/send", [
                    'api_key' => "tlsJMfglbWFelbdXLjUBx8fN9rw6MXWam9FImz2JNpb7RvFh49SOfxtyqnBO",
                    'device_key' => 'WAPI-WOSCBB',
                    'group' => '628989947251-1555941132@g.us',
                    // 'group_id' => 'BRGOYY',
                    'message' => $pesankewa
                ]);

                // $postwa = Http::post($dataurl->url."/api", [
                //     'pesan' => $pesankewa,
                //     'key' => 'T3rr454mudr4007',
                //     // 'to' => '6282366187958@c.us'
                //     'to' => '628989947251-1555941132@g.us'
                // ]);

                $datawa = json_decode($postwa->getBody()->getContents());
                // dd($post);

                DB::commit();
                return response()->json([
                    'success'=>true, 
                    'pesan'=>'Data berhasil diubah',
                    'data' => $datawa
                ]);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal diubah']);
            }
            
        }else{
            DB::rollback();
            return response()->json(['success'=>false, 'pesan'=>'Data gagal diubah']);
        }

        // $token = JWTAuth::getToken();
        // $params = JWTAuth::getPayload($token)->toArray();

        // DB::beginTransaction();
        
        // $customMessages = [
        //     'required' => ':attribute masih kosong.',
        // ];

        // $validator = \Validator::make($params, [
        //     'client' => 'required',
        //     'nama_project' => 'required',
        //     'lokasi' => 'required',
        //     'pekerjaan' => 'required',
        // ], $customMessages);
        
        // if($validator->fails()) {
        //     return response()->json([
        //         'errors' => $validator->getMessageBag()->toArray(), 
        //         'rc' => '99',
        //         'success' => false,
        //         'pesan' => ucwords($validator->errors()->first())." Periksa Kembali"
        //     ], 422);
        // }

        // $idproject = $params['project'];

        // if($params['project']=="0"){
        //     $dataproject = ProjectClient::create([
        //         'nama_project' => $params['nama_project']
        //     ]);

        //     $idproject = $dataproject->id;
        // }

        // $post = TimeSheet::where('id', $params['id'])->update([
        //     'idclient' => $this->ifnull($params['client']),
        //     'idprojectclient' => $this->ifnull($idproject),
        //     'nama_project' => $this->ifnull($params['nama_project']),
        //     'iddaerahproject' => $this->ifnull($params['lokasi']),
        //     'lokasi' => $this->ifnull($params['nama_lokasi']),
        //     'idpekerjaan' => $this->ifnull($params['pekerjaan']),
        //     'shift' => $this->ifnull($params['shift']),
        //     'idfilmpendek' => $this->ifnull($params['jenis_film_pendek']),
        //     'ambil_film_pendek' => $this->cnol($params['ambil_film_pendek']),
        //     'produksi_film_pendek' => $this->cnol($params['produksi_film_pendek']),
        //     'kembali_film_pendek' => $this->cnol($params['kembali_film_pendek']),
        //     'sisa_film_pendek' => $this->cnol($params['sisa_film_pendek']),
        //     'gagal_film_pendek' => $this->ifnull(($this->cnol($params['ambil_film_pendek']) - $this->cnol($params['produksi_film_pendek']) - $this->cnol($params['kembali_film_pendek']))),
        //     'idfilmpanjang' => $this->ifnull($params['jenis_film_panjang']),
        //     'ambil_film_panjang' => $this->cnol($params['ambil_film_panjang']),
        //     'produksi_film_panjang' => $this->cnol($params['produksi_film_panjang']),
        //     'kembali_film_panjang' => $this->cnol($params['kembali_film_panjang']),
        //     'sisa_film_panjang' => $this->cnol($params['sisa_film_panjang']),
        //     'gagal_film_panjang' => $this->ifnull($this->cnol($params['ambil_film_panjang']) - $this->cnol($params['produksi_film_panjang']) - $this->cnol($params['kembali_film_panjang'])),
        //     'ambil_penetrant' => $this->cnol($params['ambil_penetrant']),
        //     'produksi_penetrant' => $this->cnol($params['produksi_penetrant']),
        //     'kembali_penetrant' => $this->cnol($params['kembali_penetrant']),
        //     'ambil_developer' => $this->cnol($params['ambil_developer']),
        //     'produksi_developer' => $this->cnol($params['produksi_developer']),
        //     'kembali_developer' => $this->cnol($params['kembali_developer']),
        //     'ambil_cleaner' => $this->cnol($params['ambil_cleaner']),
        //     'produksi_cleaner' => $this->cnol($params['produksi_cleaner']),
        //     'kembali_cleaner' => $this->cnol($params['kembali_cleaner']),
        //     'sisa_penetrant' => $this->cnol($params['sisa_penetrant']),
        //     'sisa_developer' => $this->cnol($params['sisa_developer']),
        //     'sisa_cleaner' => $this->cnol($params['sisa_cleaner']),
        //     'ambil_white_penetrant' => $this->cnol($params['ambil_white_penetrant']),
        //     'produksi_white_penetrant' => $this->cnol($params['produksi_white_penetrant']),
        //     'kembali_white_penetrant' => $this->cnol($params['kembali_white_penetrant']),
        //     'ambil_black_penetrant' => $this->cnol($params['ambil_black_penetrant']),
        //     'produksi_black_penetrant' => $this->cnol($params['produksi_black_penetrant']),
        //     'kembali_black_penetrant' => $this->cnol($params['kembali_black_penetrant']),
        //     'sisa_white_penetrant' => $this->cnol($params['sisa_white_penetrant']),
        //     'sisa_black_penetrant' => $this->cnol($params['sisa_black_penetrant']),
        //     'ambil_lainnya' => $this->ifnull($params['ambil_lainnya']),
        //     'produksi_lainnya' => $this->ifnull($params['produksi_lainnya']),
        //     'kembali_lainnya' => $this->ifnull($params['kembali_lainnya']),
        //     'operasional_cost' => $this->ifnull($params['operasional_cost'])!=null?str_replace(".", "", $this->ifnull($params['operasional_cost'])):0,
        //     'kendaraan' => $this->ifnull($params['kendaraan']),
        //     'keterangan' => $this->ifnull($params['keterangan']),
        //     'status' => "perubahan",
        //     'tanggal' => $this->converttanggal($params['tanggal']),
        //     'idpersonil' => $params['idpersonil']
        // ]);

        // // print_r($this->converttanggal($params['tanggal']));

        // if($post){
        //     $berhasil = 0;
        //     $datapersonil = $params['personil[]'];

        //     PersonilTimesheet::where('idtimesheet', $params['id'])->delete();

        //     for ($i=0; $i < count($datapersonil); $i++) {
        //         $postpersonil = PersonilTimesheet::create([
        //             'idtimesheet' => $params['id'],
        //             'idpersonil' => $datapersonil[$i],
        //         ]);

        //         if($postpersonil){
        //             $berhasil = 1;
        //         }else{
        //             $berhasil = 0;
        //             break;
        //         }
        //     }

        //     if($berhasil==1){
        //         $pesankewa = "";
        //         if($params['pekerjaan']=="1"){
        //             $pesankewa = $this->formatRT($params['id'], "update");
        //         }else if($params['pekerjaan']=="2"){
        //             $pesankewa = $this->formatPT($params['id'], "update");
        //         }else if($params['pekerjaan']=="3"){
        //             $pesankewa = $this->formatMT($params['id'], "update");
        //         }else{
        //             $pesankewa = $this->formatLainnya($params['id'], "update");
        //         }

        //         $dataurl = UrlApi::where('id', '1')
        //             ->where('jenis', 'wa')
        //             ->first();

        //         $postwa = Http::post($dataurl->url."/api", [
        //             'pesan' => $pesankewa,
        //             'key' => 'T3rr454mudr4007',
        //             // 'to' => '6282366187958@c.us'
        //             'to' => '628989947251-1555941132@g.us'
        //         ]);

        //         $datawa = json_decode($postwa->getBody()->getContents());
        //         // dd($post);

        //         DB::commit();
        //         return response()->json([
        //             'success'=>true, 
        //             'pesan'=>'Data berhasil diubah',
        //             'data' => $datawa
        //         ]);
        //     }else{
        //         DB::rollback();
        //         return response()->json(['success'=>false, 'pesan'=>'Data gagal diubah']);
        //     }
            
        // }else{
        //     DB::rollback();
        //     return response()->json(['success'=>false, 'pesan'=>'Data gagal diubah']);
        // }
    }

    public function update2()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $produksifilmpendek = 0;
        $produksifilmpanjang = 0;

        DB::beginTransaction();
        
        $customMessages = [
            'required' => ':attribute masih kosong.',
        ];

        $validator = \Validator::make($params, [
            'client' => 'required',
            'nama_project' => 'required',
            'lokasi' => 'required',
            'pekerjaan' => 'required',
        ], $customMessages);
        
        if($validator->fails()) {
            return response()->json([
                'errors' => $validator->getMessageBag()->toArray(), 
                'rc' => '99',
                'success' => false,
                'pesan' => ucwords($validator->errors()->first())." Periksa Kembali"
            ], 422);
        }


        $idproject = $params['project'];

        if($params['project']=="0"){
            $dataproject = ProjectClient::create([
                'nama_project' => $params['nama_project']
            ]);

            $idproject = $dataproject->id;
        }

        if($params['pekerjaan']=="1"){
            $datapersonil = Personil::
                where('id', $params['idpersonil'])
                ->first();

            $datatimesheet = TimeSheet::where('id', $params['id'])->first();
            $produksifilmpendek = $datatimesheet->produksi_film_pendek;
            $produksifilmpanjang = $datatimesheet->produksi_film_panjang;
        }

        $post = TimeSheet::where('id', $params['id'])->update([
            'idclient' => $this->ifnull($params['client']),
            'idprojectclient' => $this->ifnull($idproject),
            'nama_project' => $this->ifnull($params['nama_project']),
            'iddaerahproject' => $this->ifnull($params['lokasi']),
            'lokasi' => $this->ifnull($params['nama_lokasi']),
            'idpekerjaan' => $this->ifnull($params['pekerjaan']),
            'shift' => $this->ifnull($params['shift']),
            'idfilmpendek' => $this->ifnull($params['jenis_film_pendek']),
            'ambil_film_pendek' => $this->cnol($params['ambil_film_pendek']),
            'produksi_film_pendek' => $this->cnol($params['produksi_film_pendek']),
            'kembali_film_pendek' => $this->cnol($datapersonil->saldo_film_pendek) + $this->cnol($produksifilmpendek - $params['produksi_film_pendek']),
            'sisa_film_pendek' => $this->cnol($params['sisa_film_pendek']),
            'gagal_film_pendek' => $this->ifnull(($this->cnol($params['ambil_film_pendek']) - $this->cnol($params['produksi_film_pendek']) - $this->cnol($params['kembali_film_pendek']))),
            'idfilmpanjang' => $this->ifnull($params['jenis_film_panjang']),
            'ambil_film_panjang' => $this->cnol($params['ambil_film_panjang']),
            'produksi_film_panjang' => $this->cnol($params['produksi_film_panjang']),
            'kembali_film_panjang' => $this->cnol($datapersonil->saldo_film_panjang) + $produksifilmpanjang - $this->cnol($params['produksi_film_panjang']),
            'sisa_film_panjang' => $this->cnol($params['sisa_film_panjang']),
            'gagal_film_panjang' => $this->ifnull($this->cnol($params['ambil_film_panjang']) - $this->cnol($params['produksi_film_panjang']) - $this->cnol($params['kembali_film_panjang'])),
            'ambil_penetrant' => $this->cnol($params['ambil_penetrant']),
            'produksi_penetrant' => $this->cnol($params['produksi_penetrant']),
            'kembali_penetrant' => $this->cnol($params['kembali_penetrant']),
            'ambil_developer' => $this->cnol($params['ambil_developer']),
            'produksi_developer' => $this->cnol($params['produksi_developer']),
            'kembali_developer' => $this->cnol($params['kembali_developer']),
            'ambil_cleaner' => $this->cnol($params['ambil_cleaner']),
            'produksi_cleaner' => $this->cnol($params['produksi_cleaner']),
            'kembali_cleaner' => $this->cnol($params['kembali_cleaner']),
            'sisa_penetrant' => $this->cnol($params['sisa_penetrant']),
            'sisa_developer' => $this->cnol($params['sisa_developer']),
            'sisa_cleaner' => $this->cnol($params['sisa_cleaner']),
            'ambil_white_penetrant' => $this->cnol($params['ambil_white_penetrant']),
            'produksi_white_penetrant' => $this->cnol($params['produksi_white_penetrant']),
            'kembali_white_penetrant' => $this->cnol($params['kembali_white_penetrant']),
            'ambil_black_penetrant' => $this->cnol($params['ambil_black_penetrant']),
            'produksi_black_penetrant' => $this->cnol($params['produksi_black_penetrant']),
            'kembali_black_penetrant' => $this->cnol($params['kembali_black_penetrant']),
            'sisa_white_penetrant' => $this->cnol($params['sisa_white_penetrant']),
            'sisa_black_penetrant' => $this->cnol($params['sisa_black_penetrant']),
            'ambil_lainnya' => $this->ifnull($params['ambil_lainnya']),
            'produksi_lainnya' => $this->ifnull($params['produksi_lainnya']),
            'kembali_lainnya' => $this->ifnull($params['kembali_lainnya']),
            'operasional_cost' => $this->ifnull($params['operasional_cost'])!=null?str_replace(".", "", $this->ifnull($params['operasional_cost'])):0,
            'kendaraan' => $this->ifnull($params['kendaraan']),
            'keterangan' => $this->ifnull($params['keterangan']),
            'status' => "perubahan",
            'tanggal' => $this->converttanggal($params['tanggal']),
            'idpersonil' => $params['idpersonil']
        ]);

        // print_r($this->converttanggal($params['tanggal']));

        if($post){
            $berhasil = 0;
            $datapersonil = $params['personil[]'];
            

            PersonilTimesheet::where('idtimesheet', $params['id'])->delete();

            for ($i=0; $i < count($datapersonil); $i++) {
                $postpersonil = PersonilTimesheet::create([
                    'idtimesheet' => $params['id'],
                    'idpersonil' => $datapersonil[$i],
                ]);

                if($postpersonil){
                    $berhasil = 1;
                }else{
                    $berhasil = 0;
                    break;
                }
            }

            if($berhasil==1){
                $postpersonil = Personil::
                    where('id', $params['idpersonil'])
                    ->update([
                        'saldo_film_pendek' => DB::raw('(saldo_film_pendek + '.$produksifilmpendek.') - '.$this->cnol($params['produksi_film_pendek'])),
                        'saldo_film_panjang' => DB::raw('(saldo_film_panjang + '.$produksifilmpanjang.') - '.$this->cnol($params['produksi_film_panjang']))
                    ]);

                $pesankewa = "";
                if($params['pekerjaan']=="1"){
                    $pesankewa = $this->formatRT($params['id'], "update");
                }else if($params['pekerjaan']=="2"){
                    $pesankewa = $this->formatPT($params['id'], "update");
                }else if($params['pekerjaan']=="3"){
                    $pesankewa = $this->formatMT($params['id'], "update");
                }else{
                    $pesankewa = $this->formatLainnya($params['id'], "update");
                }

                $dataurl = UrlApi::where('id', '1')
                    ->where('jenis', 'wa')
                    ->first();

                $datawa = array();

                $postwa = Http::post("https://wapisender.id/api/message/send", [
                    'api_key' => "tlsJMfglbWFelbdXLjUBx8fN9rw6MXWam9FImz2JNpb7RvFh49SOfxtyqnBO",
                    'device_key' => 'WAPI-WOSCBB',
                    'group' => '628989947251-1555941132@g.us',
                    // 'group_id' => 'BRGOYY',
                    'message' => $pesankewa
                ]);

                // $postwa = Http::post($dataurl->url."/api", [
                //     'pesan' => $pesankewa,
                //     'key' => 'T3rr454mudr4007',
                //     'to' => '6282366187958@c.us'
                //     // 'to' => '628989947251-1555941132@g.us'
                // ]);

                $datawa = json_decode($postwa->getBody()->getContents());
                // dd($post);

                DB::commit();
                return response()->json([
                    'success'=>true, 
                    'pesan'=>'Data berhasil diubah',
                    'data' => $datawa
                ]);
            }else{
                DB::rollback();
                return response()->json(['success'=>false, 'pesan'=>'Data gagal diubah']);
            }
            
        }else{
            DB::rollback();
            return response()->json(['success'=>false, 'pesan'=>'Data gagal diubah']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy()
    {
        $token = JWTAuth::getToken();
        $params = JWTAuth::getPayload($token)->toArray();

        $datatimesheet = TimeSheet::where('id', $params['id'])->first();
        $idpersonil = $datatimesheet->idpersonil;
        $produksifilmpendek = $datatimesheet->produksi_film_pendek;
        $produksifilmpanjang = $datatimesheet->produksi_film_panjang;

        $post = TimeSheet::find($params['id'])->delete();

        if($post){
            $postpersonil = Personil::
                where('id', $idpersonil)
                ->update([
                    'saldo_film_pendek' => DB::raw('saldo_film_pendek + '.$produksifilmpendek),
                    'saldo_film_panjang' => DB::raw('saldo_film_panjang + '.$produksifilmpanjang)
                ]);

            return response()->json(['success'=>true, 'pesan'=>'Data berhasil di hapus']);
        }else{
            return response()->json(['success'=>false, 'pesan'=>'Data gagal di hapus']);
        }

    }

    function converttanggal($tanggal){
        $data = explode("/", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }

    function converttanggal2($tanggal){
        $data = explode("-", $tanggal);
        return $data[2]."-".$data[1]."-".$data[0];
    }

    function ifnull($param){
        if($param==""){
            return null;
        }else if($param=="0"){
            return null;
        }else{
            return $param;
        }
    }

    function cnol($param){
        if(empty($param)){
            return "0";
        }else{
            return $param;
        }
    }

function formatRT($id, $status){
$data = TimeSheet::
    with('personiltimesheet.personil')
    ->with('client')
    
    // ->with('personil')
    ->with('pekerjaan')
    ->with('filmpendek')
    ->with('filmpanjang')
    ->where('id', $id)
    ->first();

$pesan = "*Laporan Pekerjaan RT*
------------------------------------------
*Tanggal:*  ".date("d/m/Y", strtotime($data['tanggal']))."
*Client:*  ".$data['client'][0]['nama_perusahaan']."
*Project:*  ".ucwords($data['nama_project'])."
*Lokasi:*  ".ucwords($data['lokasi'])."
*Pekerjaan:*  ".$data['pekerjaan'][0]['nama_pekerjaan']."
*Shift:*  ".ucwords($data['shift'])."\n
*Personil*
------------------------------------------
";

$datapersonil = $data['personiltimesheet'];
for ($i=0; $i < count($datapersonil); $i++) { 
    $pesan = $pesan."- ".$datapersonil[$i]['personil']['nama']."\n";
}
$pesan = $pesan."\n";

$pesan = $pesan."*".$data['filmpendek'][0]['nama_barang']."*
------------------------------------------
*Ambil:* ".$data['ambil_film_pendek']." Sheet
*Produksi:* ".$data['produksi_film_pendek']." Sheet
*Kembali:* ".$data['kembali_film_pendek']." Sheet

*".$data['filmpanjang'][0]['nama_barang']."*
------------------------------------------
*Ambil:* ".$data['ambil_film_panjang']." Sheet
*Produksi:* ".$data['produksi_film_panjang']." Sheet
*Kembali:* ".$data['kembali_film_panjang']." Sheet

*Operasional Cost:* Rp ".number_format($data['operasional_cost'],0,",",".")."
*Kendaraan:* ".$data['kendaraan']."
*Keterangan:* ".$data['keterangan'];

if(!empty($status)){
    $pesan = $pesan."\nStatus: Perubahan";
}

return $pesan;
}

function formatPT($id, $status){
    $data = TimeSheet::
        with('personiltimesheet.personil')
        ->with('client')
        
        // ->with('personil')
        ->with('pekerjaan')
        ->with('filmpendek')
        ->with('filmpanjang')
        ->where('id', $id)
        ->first();

$pesan = "*Laporan Pekerjaan PT*
------------------------------------------
*Tanggal:*  ".date("d/m/Y", strtotime($data['tanggal']))."
*Client:*  ".$data['client'][0]['nama_perusahaan']."
*Project:*  ".ucwords($data['nama_project'])."
*Lokasi:*  ".ucwords($data['lokasi'])."
*Pekerjaan:*  ".$data['pekerjaan'][0]['nama_pekerjaan']."
*Shift:*  ".ucwords($data['shift'])."\n
*Personil*
------------------------------------------
";

$datapersonil = $data['personiltimesheet'];
for ($i=0; $i < count($datapersonil); $i++) { 
    $pesan = $pesan."- ".$datapersonil[$i]['personil']['nama']."\n";
}
$pesan = $pesan."\n";

$pesan = $pesan."*Chemical*
------------------------------------------
                   ".str_pad("*Ambil*  *Produksi*  *Kembali*", 28, " ", STR_PAD_BOTH)."  
*Penetrant:*     ".str_pad($data['ambil_penetrant']."              ".$data['produksi_penetrant']."                 ".$data['kembali_penetrant'], 34, " ", STR_PAD_BOTH)."
*Developer:*     ".str_pad($data['ambil_developer']."             ".$data['produksi_developer']."                 ".$data['kembali_developer'], 34, " ", STR_PAD_BOTH)."
*Cleaner:*         ".str_pad($data['ambil_cleaner']."             ".$data['produksi_cleaner']."                 ".$data['kembali_cleaner'], 34, " ", STR_PAD_BOTH)."
------------------------------------------
*Operasional Cost:* Rp ".number_format($data['operasional_cost'],0,",",".")."
*Kendaraan:* ".$data['kendaraan']."
*Keterangan:* ".$data['keterangan'];

if(!empty($status)){
    $pesan = $pesan."\nStatus: Perubahan";
}

return $pesan;
}

function formatMT($id, $status){
    $data = TimeSheet::
        with('personiltimesheet.personil')
        ->with('client')
        
        // ->with('personil')
        ->with('pekerjaan')
        ->with('filmpendek')
        ->with('filmpanjang')
        ->where('id', $id)
        ->first();

$pesan = "*Laporan Pekerjaan MT*
------------------------------------------
*Tanggal:*  ".date("d/m/Y", strtotime($data['tanggal']))."
*Client:*  ".$data['client'][0]['nama_perusahaan']."
*Project:*  ".ucwords($data['nama_project'])."
*Lokasi:*  ".ucwords($data['lokasi'])."
*Pekerjaan:*  ".$data['pekerjaan'][0]['nama_pekerjaan']."
*Shift:*  ".ucwords($data['shift'])."\n
*Personil*
------------------------------------------
";

$datapersonil = $data['personiltimesheet'];
for ($i=0; $i < count($datapersonil); $i++) { 
    $pesan = $pesan."- ".$datapersonil[$i]['personil']['nama']."\n";
}
$pesan = $pesan."\n";

$pesan = $pesan."*Chemical*
------------------------------------------
       ".str_pad("*Ambil*     *Produksi*     *Kembali*", 30, " ", STR_PAD_BOTH)."  
*WP:*     ".str_pad($data['ambil_white_penetrant']."                ".$data['produksi_white_penetrant']."                   ".$data['kembali_white_penetrant'], 36, " ", STR_PAD_BOTH)."
*BP:*      ".str_pad($data['ambil_black_penetrant']."                ".$data['produksi_black_penetrant']."                   ".$data['kembali_black_penetrant'], 37, " ", STR_PAD_BOTH)."
*C:*        ".str_pad($data['ambil_cleaner']."                ".$data['produksi_cleaner']."                   ".$data['kembali_cleaner'], 37, " ", STR_PAD_BOTH)."
------------------------------------------
*Operasional Cost:* Rp ".number_format($data['operasional_cost'],0,",",".")."
*Kendaraan:* ".$data['kendaraan']."
*Keterangan:* ".$data['keterangan'];

if(!empty($status)){
    $pesan = $pesan."\nStatus: Perubahan";
}

return $pesan;
}

function formatLainnya($id, $status){
$data = TimeSheet::
    with('personiltimesheet.personil')
    ->with('client')
    
    // ->with('personil')
    ->with('pekerjaan')
    ->with('filmpendek')
    ->with('filmpanjang')
    ->where('id', $id)
    ->first();

$pesan = "*Laporan Pekerjaan ".$data['pekerjaan'][0]['nama_pekerjaan']."*
---------------------------------
*Tanggal:*  ".date("d/m/Y", strtotime($data['tanggal']))."
*Client:*  ".$data['client'][0]['nama_perusahaan']."
*Project:*  ".ucwords($data['nama_project'])."
*Lokasi:*  ".ucwords($data['lokasi'])."
*Pekerjaan:*  ".$data['pekerjaan'][0]['nama_pekerjaan']."
*Shift:*  ".ucwords($data['shift'])."\n
*Personil*
----------------------------------
";

$datapersonil = $data['personiltimesheet'];
for ($i=0; $i < count($datapersonil); $i++) { 
    $pesan = $pesan."- ".$datapersonil[$i]['personil']['nama']."\n";
}
$pesan = $pesan."\n";

$pesan = $pesan."----------------------------------
*Ambil:* ".$data['ambil_lainnya']."
*Produksi:* ".$data['produksi_lainnya']."
*Kembali:* ".$data['kembali_lainnya']."

*Operasional Cost:* Rp ".number_format($data['operasional_cost'],0,",",".")."
*Kendaraan:* ".$data['kendaraan']."
*Keterangan:* ".$data['keterangan'];

if(!empty($status)){
    $pesan = $pesan."\nStatus: Perubahan";
}

return $pesan;
}

// Sisa: ".$data['sisa_film_pendek']."
// Sisa: ".$data['sisa_film_panjang']."

// Sisa Penetrant: ".$data['sisa_penetrant']."
// Sisa Developer: ".$data['sisa_developer']."
// Sisa Cleaner: ".$data['sisa_cleaner']."

// Sisa White Penetrant: ".$data['sisa_white_penetrant']."
// Sisa Black Penetrant: ".$data['sisa_black_penetrant']."
// Sisa Cleaner: ".$data['sisa_cleaner']."

}
?>