<?php

namespace App\Http\Requests\Workflow;

use App\Models\Balance;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Auth;

class WorkflowByBalance extends FormRequest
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
        $companyId = (!auth()->check() ? : auth()->user()->company_id);
        return [
            'bucket_type' => 'required',
            'limit' => 'required',
            'balance_id' => 'required|integer|exists:balances,id,company_id,'.$companyId,
        ];
    }
}
