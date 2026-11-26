<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDetailPersonilProjectRequest;
use App\Http\Requests\UpdateDetailPersonilProjectRequest;
use App\Models\DetailPersonilProject;

class DetailPersonilProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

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
     * @param  \App\Http\Requests\StoreDetailPersonilProjectRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDetailPersonilProjectRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\DetailPersonilProject  $detailPersonilProject
     * @return \Illuminate\Http\Response
     */
    public function show($idfilmproject)
    {
        $data = DetailPersonilProject::
            with('personil')
            ->where('iddetailfilmproject', $idfilmproject)
            ->get();
            
        return $data;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DetailPersonilProject  $detailPersonilProject
     * @return \Illuminate\Http\Response
     */
    public function edit(DetailPersonilProject $detailPersonilProject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDetailPersonilProjectRequest  $request
     * @param  \App\Models\DetailPersonilProject  $detailPersonilProject
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDetailPersonilProjectRequest $request, DetailPersonilProject $detailPersonilProject)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DetailPersonilProject  $detailPersonilProject
     * @return \Illuminate\Http\Response
     */
    public function destroy(DetailPersonilProject $detailPersonilProject)
    {
        //
    }
}
