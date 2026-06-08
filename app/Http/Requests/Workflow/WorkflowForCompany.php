<?php

namespace App\Http\Requests\Workflow;

use App\Models\Company;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Auth;

class WorkflowForCompany extends FormRequest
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
            'workflow_name' => ['required', 'string', Rule::in(app('App\ARP\Workflow\Repositories\WorkflowTemplateRepository')->lookUpWorkflowNames($companyId, 'Company'))],
            'company_id' => 'required|integer|exists:companies,id',
            'description' => 'string',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $authUser = Auth::user();
        $company = Company::find($this->company_id);
        if ($authUser->isAdmin()){
            $this->isUserAndResidentBelongToOneCompany($validator, $authUser, $company);
        }
    }

    /**
     * @param $validator
     * @param $authUser
     * @param $resident
     */
    public function isUserAndResidentBelongToOneCompany($validator, $authUser, $company)
    {
        if($authUser->company_id != $company->id){
            $validator->after(function ($validator) {
                $validator->errors()->add('company_id', __('validation.model_belong_to_other_company', ['name' => 'company']));
            });
        }
    }

}
