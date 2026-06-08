<?php

namespace App\Http\Controllers\API;

use App\Models\TaskTemplate;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class TaskTemplateController extends Controller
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\TaskTemplate  $taskTemplate
     * @return \Illuminate\Http\Response
     */
    public function show(TaskTemplate $taskTemplate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
    /**
     * @param Request $request
     * @param TaskTemplate $taskTemplate
     * @return void
     */
    public function update(Request $request, TaskTemplate $taskTemplate)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\TaskTemplate  $taskTemplate
     * @return \Illuminate\Http\Response
     */
    public function destroy(TaskTemplate $taskTemplate)
    {
        //
    }
}
