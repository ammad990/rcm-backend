<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Gate;

class SettingIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('viewAny', 'App\Setting');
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
        return [
            'category_name' => 'exists:settings,category_name,company_id,'.(!auth()->check() ? : auth()->user()->company_id),
        ];
    }
}
