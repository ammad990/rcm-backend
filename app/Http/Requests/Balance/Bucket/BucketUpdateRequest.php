<?php

namespace App\Http\Requests\Balance\Bucket;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Gate;
use App\Models\Company;
use Auth;
use App\ARP\Company\Services\CompanyService;

class BucketUpdateRequest extends FormRequest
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
                'color' => 'nullable'
            ];
        }

        return [
            'bucket_name' => 'in:current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360',
            'color' => 'nullable'
        ];
    }
    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        if($this->color && !$this->isColor($this->color)){
            $validator->after(function ($validator) {
                $validator->errors()->add('color', __('validation.regex', ['attribute' => 'color']));
            });
        }
    }
    /**
     * Check if color is valid.
     *
     * @param string $color
     * @return bool
     */
    public function isColor($color)
    {
        return $this->isColorAsHex($color)
            || $this->isColorAsRGB($color)
            || $this->isColorAsRGBA($color);
    }

    /**
     * Check if color is in hexadecimal format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsHex($color)
    {
        return $this->isColorAsLongHex($color) || $this->isColorAsShortHex($color);
    }

    /**
     * Check if color is in rgb format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsRGB($color)
    {
        preg_match('/^(rgb)\(([01]?\d\d?|2[0-4]\d|25[0-5])(\W+)([01]?\d\d?|2[0-4]\d|25[0-5])\W+(([01]?\d\d?|2[0-4]\d|25[0-5])\))$/i',$color,$m);
        return count($m) > 0;
    }

    /**
     * Check if color is in rgba format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsRGBA($color)
    {
        preg_match('/^(rgba)\(([01]?\d\d?|2[0-4]\d|25[0-5])\W+([01]?\d\d?|2[0-4]\d|25[0-5])\W+([01]?\d\d?|2[0-4]\d|25[0-5])\)?\W+([01](\.\d+)?)\)$/i',$color,$m);
        return count($m) > 0;
    }

    /**
     * Check if color is in short hexadecimal format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsShortHex($color)
    {
        preg_match('/^#(\d|a|b|c|d|e|f){3}$/i', $color, $m);
        return count($m) > 0;
    }

    /**
     * Check if color is in long hexadecimal format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsLongHex($color)
    {
        preg_match('/^#(\d|a|b|c|d|e|f){6}$/i', $color, $m);
        return count($m) > 0;
    }
}
