<?php

namespace App\Http\Resources\Balance;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Payer\PayerForTask;
use App\Models\Company;
use Auth;
use App\ARP\Company\Services\CompanyService;

class BalanceForTask extends JsonResource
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
                'id' => $this->id,
                'total' => $this->total,
                'current' => $this->current,
                'bucket_30' => $this->bucket_30,
                'bucket_60' => $this->bucket_60,
                'bucket_60_more' => $this->bucket_90+$this->bucket_120+$this->bucket_150+$this->bucket_180+
                    $this->bucket_210+$this->bucket_240+$this->bucket_270+$this->bucket_300+$this->bucket_330+
                    $this->bucket_360+$this->bucket_390+$this->bucket_420+$this->bucket_450+$this->bucket_480+
                    $this->bucket_510+$this->bucket_540+$this->bucket_570+$this->bucket_600+$this->bucket_630+$this->bucket_660+$this->bucket_690,
                'payer' => $this->payer ? new PayerForTask($this->payer) : null,
            ];
        }
        return [
            'id' => $this->id,
            'total' => $this->total,
            'current' => $this->current,
            'bucket_30' => $this->bucket_30,
            'bucket_60' => $this->bucket_60,
            'bucket_60_more' => $this->bucket_90+$this->bucket_120+$this->bucket_150+$this->bucket_180+
                $this->bucket_210+$this->bucket_240+$this->bucket_270+$this->bucket_300+$this->bucket_330+
                $this->bucket_360,
            'payer' => $this->payer ? new PayerForTask($this->payer) : null,
        ];
    }
}
