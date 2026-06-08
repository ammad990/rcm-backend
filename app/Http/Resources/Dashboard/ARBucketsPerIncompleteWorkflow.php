<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Company;
use Auth;
use App\ARP\Company\Services\CompanyService;
use App\ARP\Workflow\Services\WorkflowService;

class ARBucketsPerIncompleteWorkflow extends JsonResource
{
    public static $company;
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */

    public function getCompanyId()
    {
        return self::$company->external_id;
    }

    public function toArray($request)
    {
        $type = isset($this->type) ? $this->type : null;
        $label = isset($this->label) ? $this->label : null;
        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            return [
                'name' =>WorkflowService::getNameWithLabel($this->name, $label),
                'total' =>$this->total,
                'type' => $type,
                'associate' => $label,
                'workflow_name' => $this->name,
                'buckets' => [
                    '690+' => floatval($this->bucket_690),
                    '660' => floatval($this->bucket_660),
                    '630' => floatval($this->bucket_630),
                    '600' => floatval($this->bucket_600),
                    '570' => floatval($this->bucket_570),
                    '540' => floatval($this->bucket_540),
                    '510' => floatval($this->bucket_510),
                    '480' => floatval($this->bucket_480),
                    '450' => floatval($this->bucket_450),
                    '420' => floatval($this->bucket_420),
                    '390' => floatval($this->bucket_390),
                    '360' => floatval($this->bucket_360),
                    '330' => floatval($this->bucket_330),
                    '300' => floatval($this->bucket_300),
                    '270' => floatval($this->bucket_270),
                    '240' => floatval($this->bucket_240),
                    '210' => floatval($this->bucket_210),
                    '180' => floatval($this->bucket_180),
                    '150' => floatval($this->bucket_150),
                    '120' => floatval($this->bucket_120),
                    '90' => floatval($this->bucket_90),
                    '60' => floatval($this->bucket_60),
                    '30' => floatval($this->bucket_30),
                    'current' => floatval($this->current),
                ]
            ];
        }

        return [
            'name' =>WorkflowService::getNameWithLabel($this->name, $label),
            'total' =>$this->total,
            'type' => $type,
            'associate' => $label,
            'workflow_name' => $this->name,
            'buckets' => [
                '360+' => floatval($this->bucket_360),
                '330' => floatval($this->bucket_330),
                '300' => floatval($this->bucket_300),
                '270' => floatval($this->bucket_270),
                '240' => floatval($this->bucket_240),
                '210' => floatval($this->bucket_210),
                '180' => floatval($this->bucket_180),
                '150' => floatval($this->bucket_150),
                '120' => floatval($this->bucket_120),
                '90' => floatval($this->bucket_90),
                '60' => floatval($this->bucket_60),
                '30' => floatval($this->bucket_30),
                'current' => floatval($this->current),
            ]
        ];
    }
}
