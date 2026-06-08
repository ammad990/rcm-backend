<?php

namespace App\Http\Controllers\API;

use Gate;
use App\Models\Company;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\ARP\Company\Services\CompanyService;

use App\Http\Resources\Company\Company as CompanyResource;

/**
 * Class CompanyController
 *
 * @group Company management
 *
 * @package App\Http\Controllers\API
 */
class CompanyController extends Controller
{
    /**
     * @var CompanyService
     */
    private $companyService;

    /**
     * CompanyController constructor.
     * @param CompanyService $companyService
     */
    public function __construct(CompanyService $companyService)
    {
        $this->companyService = $companyService;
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
//
//    /**
//     * Store a newly created resource in storage.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @return \Illuminate\Http\Response
//     */
//    public function store(Request $request)
//    {
//        //
//    }
//
//    /**
//     * Display the specified resource.
//     *
//     * @param  \App\Models\Company  $company
//     * @return \Illuminate\Http\Response
//     */
//    public function show(Company $company)
//    {
//        //
//    }

    /**
     * Display the specified resource of the current authorization user.
     *
     * @response {
     *  "data": {
     *      "external_id": 1,
     *      "name": "Thompson-Koss",
     *      "website": null
     *  }
     * }
     *
     * @return CompanyResource
     */
    public function current(){
        $response = Gate::inspect('current', Company::class);
        if ($response->allowed()) {
            return new CompanyResource($this->companyService->getAuthUserCompany());
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function get24BucketCompanies(Request $request){
        if($request->details){
            return response()->json(['data' => CompanyResource::collection($this->companyService->get24BucketCompanies())]);
        }
        return response()->json(['data' => Company::Has24Buckets()->pluck('external_id')->toArray()]);
    }
}
