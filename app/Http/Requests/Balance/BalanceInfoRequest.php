<?php

namespace App\Http\Requests\Balance;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BalanceInfoRequest extends FormRequest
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
            'categories' => 'array',
            'categories.*' => 'string|in:Balance Notes,Bucket Notes,Resident Notes,EMR Notes,Task Notes,Task logs,Workflow logs,Bucket logs,Bucket attachments,Balance attachments',
            'search' => 'string'
        ];
    }
}
