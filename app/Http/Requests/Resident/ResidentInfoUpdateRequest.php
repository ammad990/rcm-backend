<?php

namespace App\Http\Requests\Resident;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Gate;

class ResidentInfoUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('update', $this->resident);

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
            'summary' => 'nullable|string',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $this->isExistsResidentInfo($validator);
    }

    private function isExistsResidentInfo($validator)
    {
        if((!$this->resident->residentInfo()->exists())){
            $validator->after(function ($validator) {
                $validator->errors()->add('summary', __('validation.record_not_exists'));
            });
        }
    }
}
