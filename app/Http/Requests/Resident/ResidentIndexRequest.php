<?php

namespace App\Http\Requests\Resident;

use Illuminate\Foundation\Http\FormRequest;

class ResidentIndexRequest extends FormRequest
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
            'page' => 'numeric',
            'per_page' => 'numeric',
            'resident' => 'string',
            'birth_date' => 'date_format:Y-m-d',
            'facility' => 'string',
            'discharged_date' => 'date_format:Y-m-d',
            'search' => 'string',
        ];
    }
}
