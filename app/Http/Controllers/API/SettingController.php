<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\Setting\SettingMultipleUpdateRequest;
use App\Models\Setting;
use App\Http\Controllers\Controller;
use App\ARP\Setting\Services\SettingService;

use App\Http\Resources\Setting\Setting as SettingResource;
use App\Http\Requests\Setting\SettingIndexRequest;
use App\Http\Requests\Setting\SettingUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Class SettingController
 *
 * @group Setting management
 *
 * @package App\Http\Controllers\API
 */
class SettingController extends Controller
{

    /**
     * @var SettingService
     */
    private $settingService;

    /**
     * SettingController constructor.
     * @param SettingService $settingService
     */
    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    /**
     * Display a listing of the resource.
     *
     * @urlParam category_name The name of the setting category. Available names: 'inbox-sorting', 'ar-aging-sorting'.
     *
     * @response {
     * "data": [
     * {
     *      "id": 1,
     *      "category_name": "inbox-sorting",
     *      "name": "Due Date, then AR ($)",
     *      "state": "1",
     *      "detail": "* *Due Date*, then by\r\n* *AR ($)*, then by\r\n* *Resident* name, then by\r\n* *Workflow Task* number",
     *      "user_id": null,
     *      "updated_at": "2020-09-24"
     * }]
     *}
     *
     * @return \Illuminate\Http\Response
     */
    public function index(SettingIndexRequest $request)
    {
        return SettingResource::collection($this->settingService->getSettings($request->toArray()));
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

//    /**
//     * Display the specified resource.
//     *
//     * @return mixed
//     */
//    public function show()
//    {
//        //
//    }

    /**
     * Update the specified resource in storage.
     *
     * @urlParam state required The state is boolean value. Available values: true, false
     *
     * @response {
     *   "message": "The Inbox Setting successfully saved!"
     * }
     * @response  403 {
     *  "message": "You do not have permissions for this action"
     * }
     * @response  500 {
     *  "message": "Server error. Try to repeat your action"
     * }
     *
     * @param SettingUpdateRequest $request
     * @param $categoryName
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Setting $setting, SettingUpdateRequest $request)
    {
        $this->settingService->updateSetting($setting, $request->all());
        $user = auth()->user();
        Log::info("Settings - {$setting->category_name} - {$setting->name} has been " . ($setting->state == 1 ? 'enabled' : 'disabled') . " at company {$user->company->name} ({$user->company->external_id}) by user {$user->email}" ,['setting_category' => $setting->category_name]);
        return response()->json(['message' => __('success.saved', ['name' => ucwords(str_replace('-', ' ', $setting->category_name))])], 200);
    }

    /**
     * Update set of resources in storage
     *
     * @response {
     *  "message" : "The Ar Aging Bucket Color successfully saved"
     * }
     *
     * @param SettingMultipleUpdateRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateMultiple(SettingMultipleUpdateRequest $request)
    {
        $user = auth()->user();
        foreach ($request->data as $data) {
            $setting = Setting::where('id', $data['setting_id'])->first();
            $this->settingService->updateSetting($setting, $data);
            Log::info("Settings - {$setting->category_name} - {$setting->name} has been " . ($setting->state == 1 ? 'enabled' : 'disabled') . " at company {$user->company->name} ({$user->company->external_id}) by user {$user->email}" ,['setting_category' => $setting->category_name]);
        }
        return response()->json(['message' => __('success.saved', ['name' => ucwords(str_replace('-', ' ', $setting->category_name))])], 200);

    }

//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  int  $id
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy($id)
//    {
//        //
//    }
}
