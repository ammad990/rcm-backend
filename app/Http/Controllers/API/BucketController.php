<?php

namespace App\Http\Controllers\API;

use Gate;
use App\Models\Balance;
use App\Http\Controllers\Controller;
use App\Http\Requests\Balance\Bucket\BucketShowRequest;
use App\Http\Resources\Balance\Bucket as BucketResource;
use App\Http\Requests\Balance\Bucket\BucketUpdateRequest;
use App\ARP\Bucket\Services\BucketService;
use App\ARP\ColorLabelLog\ColorLabelLogService;
use Auth;
/**
 * Class BucketController
 *
 * @group Bucket management
 *
 * @package App\Http\Controllers\API
 */
class BucketController extends Controller
{
    /**
     * @var BucketService
     */
    protected $bucketService;

    /**
     * BucketController constructor.
     * @param BucketService $bucketService
     */

    protected $colorLabelLogService;
    public function __construct(BucketService $bucketService,
                                ColorLabelLogService  $colorLabelLogService)
    {
        $this->bucketService = $bucketService;
        $this->colorLabelLogService = $colorLabelLogService;
    }

    /**
     * Get detail for bucket of balance
     *
     * @urlParam bucket_name string The bucket name of balance. Allowed values: bucket_30, bucket_60, bucket_90, bucket_120, bucket_150, bucket_180, bucket_210, bucket_240, bucket_270, bucket_300, bucket_330, bucket_360
     *
     * @response {
     *    "data": {
     *       "balance_id": 14607,
     *       "resident": {
     *           "resident_id": "4695",
     *           "first_name": "Jack",
     *           "last_name": "Nelson",
     *           "middle_name": "A"
     *       },
     *       "payer_desc": "Private Pay Minnesota Rugs",
     *       "bucket_name": "bucket_180",
     *       "bucket_total": "8995.20",
     *       "bucket_color": "#45674",
     *       "bucket_notes": [{
     *           "id": 1,
     *           "bucket_name": "bucket_30",
     *           "bucket_name_current": "bucket_30",
     *           "bucket_balance": "8269.62",
     *           "note": "sdgxdfg",
     *           "created_at": "Wed 01/13/2021 04:24pm",
     *           "updated_at": "Thu 04/01/2021 09:00am",
     *           "deleted_at": null,
     *           "user": {
     *               "id": 137,
     *               "first_name": "Christine",
     *               "last_name": "Solis",
     *               "deleted_at": "2020-12-17T16:45:38.000000Z"
     *           }
     *       }]
     *  }
     * }
     *
     * @param Balance $balance
     * @param BucketShowRequest $request
     * @return BucketResource
     */
    public function show($id, BucketShowRequest $request)
    {
        $balance = Balance::withTrashed()->findOrFail($id);
        $response = Gate::inspect('view', $balance);
        if ($response->allowed()) {
            return new BucketResource($this->bucketService->getBucket($balance, $request->all()));
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Save detail for bucket of balance
     *
     * @urlParam bucket_name string The bucket name of balance. Allowed values: bucket_30, bucket_60, bucket_90, bucket_120, bucket_150, bucket_180, bucket_210, bucket_240, bucket_270, bucket_300, bucket_330, bucket_360
     * @urlParam color string The color for bucket of balance.
     *
     * @response {
     *    "message": "The data successfully saved!"
     * }
     *
     * @param Balance $balance
     * @param BucketUpdateRequest $request
     * @return \Illuminate\Http\JsonResponse|int
     */
    public function update(Balance $balance, BucketUpdateRequest $request)
    {
        $this->bucketService->saveBucketDetail($balance, $request->all());
        $colorLabelLog = $this->colorLabelLogService->getLastColorLabelLog(Auth::user()->company->id);
        $colorLabelDate = $this->colorLabelLogService->getColorLabelDate($balance->id, $request['bucket_name']);
        if($colorLabelDate){
            $colorLabelLog['label_date'] = $colorLabelDate;
        }
        return response()->json(['message' => __('success.saved', ['name' => 'data']), 'colorLabelLog' => $colorLabelLog], 200);
    }
}
