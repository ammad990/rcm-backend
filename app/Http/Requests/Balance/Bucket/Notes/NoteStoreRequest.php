<?php

namespace App\Http\Requests\Balance\Bucket\Notes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Gate;
use App\Models\Company;
use Auth;
use App\ARP\Company\Services\CompanyService;

class NoteStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('update', $this->balance);
        if (!$response->allowed()) {
            throw new HttpResponseException(response()->json(['message' => $response->message()], $response->code()));
        }
        return true;
    }

    public function getCompanyId()
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $companyId = $company->external_id;

        return $companyId;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if (CompanyService::is24BucketCompany($this->getCompanyId())) {
            return [
                'bucket_name' => 'in:current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360,bucket_390,bucket_420,bucket_450,bucket_480,bucket_510,bucket_540,bucket_570,bucket_600,bucket_630,bucket_660,bucket_690',
                'note' => 'nullable|string',
                'bucket_date' => 'required|string',
            ];
        }

        return [
            'bucket_name' => 'in:current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360',
            'note' => 'nullable|string',
            'bucket_date' => 'required|string',
        ];
    }
}
