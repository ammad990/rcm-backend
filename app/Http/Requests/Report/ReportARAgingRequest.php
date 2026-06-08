<?php

namespace App\Http\Requests\Report;

use App\Models\Balance;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\ColorRule;
use App\Models\Company;
use App\ARP\Company\Services\CompanyService;
use App\Models\Facility;
use Illuminate\Support\Facades\Auth;

class ReportARAgingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        return $company->external_id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $companyId = (!auth()->check() ?: auth()->user()->company_id);
        $validationRules = [
            'resident' => 'string',
            'discharged_date' => 'string',
            'payers' => 'array',
            'payers.*' => 'integer|exists:payers,id,company_id,' . ($companyId),
            'payer_types' => 'array',
            'payer_types.*' => 'integer|exists:payer_types,id,company_id,' . ($companyId),
            'workflow' => 'string',
            'resident_id' => 'integer',
            'facilities' => 'array',
            'facilities.*' => [
                'integer',
                function ($attribute, $value, $fail) use ($companyId) {
                    if ($value != -1 && !Facility::where('id', $value)
                        ->where('company_id', $companyId)
                        ->exists()) {
                        $fail(__('validation.exists', ['attribute' => 'facility id']));
                    }
                }
            ],
            'search' => 'string',
            'discharged_date_type' => 'string|in:with_date,without_date',
            'order_by' => 'array',
            'order_by.*' => 'array|min:1|max:2',
            'order_by.*.column' => 'string|in:' . implode(',', Balance::$orderable),
            'order_by.*.order' => 'string|in:asc,desc',
            'buckets_colors' => 'array',
            'buckets_colors.*' => 'array',
            'buckets_colors.*.colors.*' => ['nullable', 'string', new ColorRule()],
            'file_extension' => 'in:xlsx,csv',
            'visible_columns_ordered' => 'string',
        ];

        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            $validationRules['buckets_colors.*.bucket_name'] = 'string|in:current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360,bucket_390,bucket_420,bucket_450,bucket_480,bucket_510,bucket_540,bucket_570,bucket_600,bucket_630,bucket_660,bucket_690';
        } else {
            $validationRules['buckets_colors.*.bucket_name'] = 'string|in:current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360';
        }
        return $validationRules;
    }
}
