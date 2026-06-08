<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\ColorLabelResource;
use App\Models\Balance;
use App\Models\User;
use App\Models\ColorLabel;
use App\Models\ColorLabelOrder;
use App\Http\Requests\ColorLabel\ColorLabelRequest;
use App\Http\Requests\ColorLabel\ColorLabelDestroyRequest;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use function Clue\StreamFilter\fun;
use Carbon\Carbon;
use App\Helpers\ARPCache;
use App\Models\ColorLabelChangeLog;

class ColorLabelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $userId = Auth::id();
        $companyId = Auth::user()->company_id;
        $rootCacheKey = "COLOR_LABELS_FOR_COMPANY_{$companyId}";
        $paramsKey = "user_{$userId}";


        if (ARPCache::hexists($rootCacheKey, $paramsKey)) {
            return response()->json(unserialize(ARPCache::hget($rootCacheKey, $paramsKey)));
        }

        // Attempt to retrieve data from cache
        $colors = ColorLabel::where('company_id', $companyId)
            ->with(['bucketDetails' => function ($query) use ($companyId) {
                $query->whereHas('balance', function ($query) use ($companyId) {
                    $query->whereHas('company', function ($query) use ($companyId) {
                        $query->where('id', $companyId);
                    });
                });
            }])
            ->get();



        $colorOrder = ColorLabelOrder::where('company_id', $companyId)
            ->where('user_id', $userId)->pluck('order', 'color_label_id');

        // Sort colors by the color order
        $sortedColors =  collect($colors)->sortBy(function ($color) use ($colorOrder) {
            $color->order = $colorOrder->get($color->id, PHP_INT_MAX);
            return $color->order;
        });

        $response = ColorLabelResource::collection($sortedColors);

        // Store data in cache
        ARPCache::hset($rootCacheKey, $paramsKey, serialize($response));
        return response()->json($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(ColorLabelRequest $request)
    {
        $color_label = new ColorLabel();
        $color_label->fill($request->all());
        $color_label->company_id = Auth::user()->company_id;
        $color_label->save();
        return response()->json(new ColorLabelResource($color_label));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(ColorLabelRequest $request, $id)
    {
        $color_label = ColorLabel::findOrFail($id);
        $old_color = $color_label->hex_color;
        $oldColorObject = clone $color_label;
        $color_label->fill($request->all());
        $color_label->company_id = Auth::user()->company_id;
        if ($color_label->save()) {
            $this->addColorChangeLogs($oldColorObject, $color_label);
        }
        return response()->json($color_label);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(ColorLabelDestroyRequest $request, $id)
    {
        $color_label = ColorLabel::findOrFail($id);
        $old_color = $color_label->hex_color;
        $this->changeBucketDetailsColors($old_color, null);
        if ($color_label->delete()) {
            $this->changeBucketDetailsColors($old_color, null);
            return response()->json(['message' => 'Color label removed']);
        }
    }

    /**
     * Change color label order by user
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function changeColorLabelOrder(Request $request)
    {
        $data = collect();
        $user_id = Auth::user()->id;
        $company = Auth::user()->company_id;

        ColorLabelOrder::where('user_id', $user_id)->where('company_id', $company)->delete();

        foreach ($request->colors as $key => $color) {
            $color_label = ColorLabel::where('id', $color['id'])
                ->where('company_id', $company)->first();
            $data->push(['color_label_id' => $color_label->id, 'user_id' => $user_id, 'company_id' => $company, 'order' => $key]);
        }
        ColorLabelOrder::insert($data->toArray());
        return response()->json($request->all());
    }

    /**
     * Change balance bucket color once color change from the edit mode.
     *
     * @param $old_color
     * @param $new_color
     * @return void
     */
    private function changeBucketDetailsColors($old_color, $new_color)
    {
        DB::table('balances')
            ->leftJoin('bucket_details', 'balances.id', '=', 'bucket_details.balance_id')
            ->where('company_id', Auth::user()->company_id)
            ->where('bucket_details.color', $old_color)
            ->update(['bucket_details.color' => $new_color]);
    }
    /**
     * Change balance bucket color once color change from the edit mode.
     * Keep the logs in color logs
     * @param $old_color object
     * @param $new_color object
     * @return void
     */
    public function addColorChangeLogs($old_color, $new_color)
    {
        $company_id = Auth::user()->company_id;
        /* Update Colors
        *  Balances and Buckets
        */
        $this->changeBucketDetailsColors($old_color->hex_color, $new_color->hex_color);

        /* Update Colors and Labels
        *  Balances and Buckets
        */
        $balances = DB::table('balances')
            ->leftJoin('bucket_details', 'balances.id', '=', 'bucket_details.balance_id')
            ->where('company_id', $company_id)
            ->where('bucket_details.color', $new_color->hex_color)
            ->whereNull('balances.deleted_at')
            ->select('balances.company_id', 'bucket_details.*')
            ->get();

        $colorLabelService = App('App\ARP\ColorLabelLog\ColorLabelLogService');

        if($old_color->hex_color != $new_color->hex_color) {

            $bucket_date = Carbon::now();
            foreach ($balances as $balance) {
                $colorLabelService->saveColorChangeLogs($balance->balance_id, $balance->bucket_name, $balance->bucket_name_current, $balance->bucket_balance, $old_color, $new_color, $bucket_date, $balance->company_id);
            }
            return;
        }

        if ($old_color->label != $new_color->label && $old_color->hex_color == $new_color->hex_color) {
            $colorLabelService->updateColorLabels($old_color, $new_color, $balances, $company_id);
        }
    }
}
