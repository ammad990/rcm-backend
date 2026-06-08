<?php

namespace App\Http\Requests\Workflow;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Auth;

class WorkflowForFacility extends FormRequest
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
            'workflow_name' => ['required', 'string', Rule::in(app('App\ARP\Workflow\Repositories\WorkflowTemplateRepository')->lookUpWorkflowNames($companyId, 'Facility'))],
            'facility_id' => 'required|integer|exists:facilities,id,company_id,'.$companyId,
            'description' => 'string',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $authUser = Auth::user();
        $facility = Facility::find($this->facility_id);
        if ($authUser->isAdmin()){
            $this->isUserAndResidentBelongToOneCompany($validator, $authUser, $facility);
        }
    }

    /**
     * @param $validator
     * @param $authUser
     * @param $resident
     */
    public function isUserAndResidentBelongToOneCompany($validator, $authUser, $facility)
    {
        if($authUser->company_id != $facility->company_id){
            $validator->after(function ($validator) {
                $validator->errors()->add('facility_id', __('validation.model_belong_to_other_company', ['name' => 'facility']));
            });
        }
    }

}
