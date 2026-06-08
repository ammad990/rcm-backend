<?php

namespace App\Http\Requests\Facility;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacilityUpdateAllRequest extends FormRequest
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'data.*.id' => ['integer',  Rule::exists('facilities', 'id')],
            'data.*.npi' => 'integer|nullable',
            'data.*.tax_id' => 'integer|nullable',
            'data.*.address' => 'string|nullable',
            'data.*.enabled' => 'boolean',
        ];
    }
}
