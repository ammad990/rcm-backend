<?php

namespace App\Http\Requests\Support;

use Illuminate\Foundation\Http\FormRequest;

class SupportFormStoreRequest extends FormRequest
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
            'topic' => 'required|string',
            'category' => 'required|string',
            'details' => 'required|string',
            'attachments.*' => 'file|mimes:xls,xlsx,pdf,text/plain,docx,doc,odt,txt,png,jpg,gif,jpeg',
        ];
    }
}
