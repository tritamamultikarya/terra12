<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectClientRequest;
use App\Http\Requests\UpdateProjectClientRequest;
use App\Models\ProjectClient;

class ProjectClientController extends Controller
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
     * @param  \App\Http\Requests\StoreProjectClientRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProjectClientRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ProjectClient  $projectClient
     * @return \Illuminate\Http\Response
     */
    public function show(ProjectClient $projectClient)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ProjectClient  $projectClient
     * @return \Illuminate\Http\Response
     */
    public function edit(ProjectClient $projectClient)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateProjectClientRequest  $request
     * @param  \App\Models\ProjectClient  $projectClient
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProjectClientRequest $request, ProjectClient $projectClient)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ProjectClient  $projectClient
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProjectClient $projectClient)
    {
        //
    }
}
