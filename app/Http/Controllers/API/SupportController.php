<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Support\SupportFormStoreRequest;
use App\ARP\Support\Services\SupportService;
use Exception;

/**
 * Class SupportController
 *
 * @group Support management
 *
 * @package App\Http\Controllers\API
 */
class SupportController extends Controller
{
    /**
     * @var SupportService
     */
    private $supportService;

    /**
     * SupportController constructor.
     * @param SupportService $supportService
     */
    public function __construct(SupportService $supportService)
    {
        $this->supportService = $supportService;
    }

//    /**
//     * Display a listing of the resource.
//     *
//     * @return \Illuminate\Http\Response
//     */
//    public function index()
//    {
//        //
//    }

    /**
     * Store a newly created resource in storage.
     *
     * @bodyParam topic string required The topic of support form.
     * @bodyParam category string required The category of support form.
     * @bodyParam details string required The details of support form.
     * @bodyParam attachments array The array of attached to the support form files
     *
     * @response {
     *   "message": "Your message successfully sent!"
     * }
     *
     * @param SupportFormStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(SupportFormStoreRequest $request)
    {
        try {
            $this->supportService->storeForm($request->all());
            return response()->json(['message' => __('success.massage_sent')],200);
        } catch (Exception $e){
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        }
    }

//    /**
//     * Display the specified resource.
//     *
//     * @param  \App\Support  $support
//     * @return \Illuminate\Http\Response
//     */
//    public function show(Support $support)
//    {
//        //
//    }
//
//    /**
//     * Update the specified resource in storage.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @param  \App\Support  $support
//     * @return \Illuminate\Http\Response
//     */
//    public function update(Request $request, Support $support)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  \App\Support  $support
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy(Support $support)
//    {
//        //
//    }
}
