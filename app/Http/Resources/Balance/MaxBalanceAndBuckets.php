<?php

namespace App\Http\Resources\Balance;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Company;
use Auth;
use App\ARP\Company\Services\CompanyService;

class MaxBalanceAndBuckets extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */

    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $companyId = $company->external_id;

        return $companyId;
    }

    public function toArray($request)
    {
        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            return [
                'total' => $this->total,
                'current' => $this->current,
                'bucket_30' => $this->bucket_30,
                'bucket_60' => $this->bucket_60,
                'bucket_90' => $this->bucket_90,
                'bucket_120' => $this->bucket_120,
                'bucket_150' => $this->bucket_150,
                'bucket_180' => $this->bucket_180,
                'bucket_210' => $this->bucket_210,
                'bucket_240' => $this->bucket_240,
                'bucket_270' => $this->bucket_270,
                'bucket_300' => $this->bucket_300,
                'bucket_330' => $this->bucket_330,
                'bucket_360' => $this->bucket_360,
                'bucket_390' => $this->bucket_390,
                'bucket_420' => $this->bucket_420,
                'bucket_450' => $this->bucket_450,
                'bucket_480' => $this->bucket_480,
                'bucket_510' => $this->bucket_510,
                'bucket_540' => $this->bucket_540,
                'bucket_570' => $this->bucket_570,
                'bucket_600' => $this->bucket_600,
                'bucket_630' => $this->bucket_630,
                'bucket_660' => $this->bucket_660,
                'bucket_690' => $this->bucket_690,
            ];
        }

        return [
            'total' => $this->total,
            'current' => $this->current,
            'bucket_30' => $this->bucket_30,
            'bucket_60' => $this->bucket_60,
            'bucket_90' => $this->bucket_90,
            'bucket_120' => $this->bucket_120,
            'bucket_150' => $this->bucket_150,
            'bucket_180' => $this->bucket_180,
            'bucket_210' => $this->bucket_210,
            'bucket_240' => $this->bucket_240,
            'bucket_270' => $this->bucket_270,
            'bucket_300' => $this->bucket_300,
            'bucket_330' => $this->bucket_330,
            'bucket_360' => $this->bucket_360,
        ];
    }
}
