<?php

namespace App\Http\Requests\Workflow;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Auth;

class WorkflowByPatient extends FormRequest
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
            'limit' => 'required',
            'resident_id' => 'required|integer|exists:residents,id,company_id,'.$companyId,
        ];
    }
}
