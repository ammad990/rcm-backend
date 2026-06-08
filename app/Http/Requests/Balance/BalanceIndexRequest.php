<?php

namespace App\Http\Requests\Balance;

use App\Models\Balance;
use App\Rules\CustomFilterValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Gate;
use App\Rules\ColorRule;
use App\Models\Company;
use App\ARP\Company\Services\CompanyService;
use Illuminate\Support\Facades\Auth;

class BalanceIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('viewAny', 'App\Balance');
        if (!$response->allowed()) {
            throw new HttpResponseException(response()->json(['message' => $response->message()], $response->code()));
        }
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $companyId = (!auth()->check() ?: auth()->user()->company_id);
        $orderByRules = implode(',', Balance::$orderable);
        $orderByRules .=','.'bucket_subTotal';
        $commonRules = [
            'page' => 'integer',
            'per_page' => 'integer',
            'resident' => 'string',
            'discharged_date' => 'date_format:Y-m-d',
            'payers' => 'array',
            'payer_types' => 'array',
            'workflow' => 'string',
            'workflows' => 'array',
            'workflow.*' => 'string|exists:workflow_templates,name,company_id,' . $companyId,
            'resident_id' => 'integer',
            'facilities' => 'array',
            'facilities.*' => 'integer|exists:facilities,id,company_id,' . $companyId,
            'search' => 'string',
            'discharged_date_type' => 'string|in:with_date,without_date',
            'order_by' => 'array',
            'order_by.*' => 'array|min:1|max:2',
            'order_by.*.column' => 'string|in:' . $orderByRules,
            'order_by.*.order' => 'string|in:asc,desc',
            'buckets_colors' => 'array',
            'buckets_colors.*.bucket_name' => 'string|in:current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360,bucket_390,bucket_420,bucket_450,bucket_480,bucket_510,bucket_540,bucket_570,bucket_600,bucket_630,bucket_660,bucket_690',
            'buckets_colors.*' => 'array',
            'buckets_colors.*.colors.*' => ['nullable', 'string', new ColorRule()],
            'sorting_id' => 'integer|exists:settings,id,category_name,ar-aging-sorting,company_id,' . $companyId,
            'custom_filter' => ['nullable', 'array', new CustomFilterValidationRule()]
        ];

        $companySpecificRules = [
            'buckets_colors.*.bucket_name' => 'string|in:bucket_390,bucket_420,bucket_450,bucket_480,bucket_510,bucket_540,bucket_570,bucket_600,bucket_630,bucket_660,bucket_690',
        ];

        if (CompanyService::is24BucketCompanyByDbId(Auth::user()->company_id)) {
            return array_merge($commonRules, $companySpecificRules);
        }

        return $commonRules;
    }
}
