<?php

namespace App\Http\Requests\Setting;

use App\Models\Setting;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SettingMultipleUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        foreach ($this->data as $data) {
            $setting = Setting::findOrFail($data['setting_id']);
            $response = Gate::inspect('update', $setting);
            if (!$response->allowed()) {
                throw new HttpResponseException(response()->json(['message' => $response->message()], $response->code()));
            }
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
            'data.*.setting_id' => 'required|numeric',
            'data.*.state' => 'required|boolean'
        ];
    }
}
