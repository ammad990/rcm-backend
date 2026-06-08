<?php

namespace App\ARP\Setting\Services;

use App\Models\Setting;

use App\ARP\Setting\Repositories\SettingRepository;

use App\Traits\TableFilters;

use Auth;
use Illuminate\Http\Exceptions\HttpResponseException;
use Exception;

class SettingService
{
    use TableFilters;

    /**
     * @var SettingRepository
     */
    private $settingRepository;


    /**
     * SettingPolicyService constructor.
     * @param SettingRepository $settingRepository
     */
    public function __construct(SettingRepository $settingRepository)
    {
        $this->settingRepository = $settingRepository;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getSettings($filters = [])
    {
        $filters = $this->prepareFilters($filters);

        return $this->settingRepository->fetchAll($filters);
    }

    public function updateSetting($setting, $data)
    {
        try {
            switch ($setting->category_name){
                case 'inbox-sorting' :
                case 'ar-aging-sorting' :
                    $this->setSortingSetting($setting, $data);
                    break;
                case 'ar-aging-bucket-color' :
                case 'ar-aging-note-counter' :
                    $this->setBucketSetting($setting, $data);
            }
        } catch (Exception $e) {
            throw new HttpResponseException(response()
                ->json(['message' => __('error.server_error')], 500));
        }
    }

    /**
     * @param $categoryName
     * @param $request
     */
    private function setSortingSetting($setting, $data)
    {
        if($setting->state == $data['state']) return;

        $setting = Setting::where([
            'category_name' => $setting->category_name,
            'company_id' => Auth::user()->company_id])
            ->where( 'id', $data['state'] ? '=' : '!=', $setting->id)->first();

        if(!$setting) return;

        $setting->update(['state' => true, 'user_id' => Auth::user()->id]);

        Setting::where([
            'category_name' => $setting->category_name,
            'company_id' => Auth::user()->company_id])
            ->where( 'id', '!=', $setting->id)
            ->update(['state' => false, 'user_id' => Auth::user()->id]);
    }

    /**
     * @param $setting
     * @param $data
     * @return void
     */
    private function setBucketSetting($setting, $data)
    {
        Setting::where([
            'category_name' => $setting->category_name,
            'company_id' => Auth::user()->company_id])
            ->where( 'id', $setting->id)
            ->update(['state' => (bool)$data['state'], 'user_id' => Auth::user()->id]);
    }

    /**
     * @param $categoryName
     * @return mixed
     */
    public function getTurnedSetting($categoryName)
    {
        return Setting::firstWhere([
            'category_name' => $categoryName,
            'state' => 1,
            'company_id' => Auth::user()->company_id]);
    }
}
