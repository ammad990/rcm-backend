<?php

namespace App\Http\Requests\Balance;

use Illuminate\Foundation\Http\FormRequest;

class BalanceWatchedRequest extends FormRequest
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
            'categories.*' => 'string|in:EMR Notes,Resident Notes,Balance Notes,Bucket Notes,Workflow logs,Task Notes,Task logs,Bucket logs,Bucket attachments,Balance attachments',
        ];
    }
}
