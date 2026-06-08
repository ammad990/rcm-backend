<?php

namespace App\Http\Controllers\API;

use Gate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\ARP\Payer\Services\PayerService;
use App\ARP\Payer\Services\PayerTypeService;

use App\Http\Requests\Payer\PayerIndexRequest;

use App\Http\Resources\Payer\Payers as PayersResource;
use App\Http\Resources\Payer\PayerType as PayerTypeResource;
use App\Http\Resources\Payer\PayersTotalBalance as PayersTotalBalanceResource;
use App\Models\PowerbiPayerTypes;
use App\Models\PowerbiPayerNames;
use App\Http\Resources\Payer\PowerbiPayers as PowerbiPayersResource;
use Auth;
/**
 * Class PayerController
 *
 * @group Payer management
 *
 * @package App\Http\Controllers\API
 */
class PayerController extends Controller
{
    /**
     * @var PositionService
     */
    protected $payerService;

    /**
     * @var PayerTypeService
     */
    protected $payerTypeService;


    /**
     * PayerController constructor.
     * @param PayerService $payerService
     * @param PayerTypeService $payerTypeService
     */
    public function __construct(PayerService $payerService,
                                PayerTypeService $payerTypeService)
    {
        $this->payerService = $payerService;
        $this->payerTypeService = $payerTypeService;
    }

    /**
     * Display a listing of the resource.
     *
     * @urlParam payer_desc The data for filter by payer description
     * @urlParam payer_type The data of payer type for filter by payer type
     * @urlParam payer_types The array of payer type ids for filter by payer type
     * @urlParam search The data for search by : payer desc, payer type
     *
     * @response {
     *     "data": [{
     *       "id": 1,
     *       "desc": "Medicare Wisconsin (WI)",
     *       "code": "MCA",
     *       "code2": "WI",
     *       "account": "111100",
     *       "type": {
     *               "id": 1,
     *               "name": "Medicare A"
     *           }
     *       },
     *       {
     *       "id": 2,
     *       "desc": "Patient Liability (310)",
     *       "code": "PL",
     *       "code2": "",
     *       "account": "111310",
     *       "type": {
     *               "id": 2,
     *               "name": "Private"
     *          }
     *       }]
     * }
     * @return \Illuminate\Http\Response
     */
    public function index(PayerIndexRequest $request)
    {
        $response = Gate::inspect('viewAny', 'App\Balance');
        if ($response->allowed()) {
            return PayersResource::collection($this->payerService->getPayers($request->all()));
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }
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
//     * @param  \App\Payer  $payer
//     * @return \Illuminate\Http\Response
//     */
//    public function show(Payer $payer)
//    {
//        //
//    }
//
//    /**
//     * Update the specified resource in storage.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @param  \App\Payer  $payer
//     * @return \Illuminate\Http\Response
//     */
//    public function update(Request $request, Payer $payer)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  \App\Payer  $payer
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy(Payer $payer)
//    {
//        //
//    }

    /**
     * Display the list  of payer types.
     *
     * @response {
     *  "data": [{
     *      "id": 36,
     *      "name": "Medicaid"
     * },
     * {
     *      "id": 37,
     *      "name": "Medicare A"
     * }]
     * }
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function payersType()
    {
        return PayerTypeResource::collection($this->payerTypeService->getPayersType());
    }

    /**
     * Display total balance by payers
     *
     * @response {
     * "data": [{
     *      "id": 518,
     *      "total": "386084.03"
     * },
     * {
     *      "id": 519,
     *      "total": "1131474.32"
     * }]
     * }
     * @return mixed
     */
    public function payersTotal()
    {
        return PayersTotalBalanceResource::collection($this->payerService->getPayersTotal());
    }

    public function powerbiPayerTypes() 
    {
        $user = Auth::user();    
        $powerBiPayerTypes = PowerbiPayerTypes::where('company_external_id',$user->company?->external_id)->get();
        return PayerTypeResource::collection($powerBiPayerTypes);
    }

    public function powerbiPayerNames() 
    {
        $user = Auth::user();    
        $powerBiPayerNames = PowerbiPayerNames::where('company_external_id',$user->company?->external_id)->get();
        return PowerbiPayersResource::collection($powerBiPayerNames);
    }
}
