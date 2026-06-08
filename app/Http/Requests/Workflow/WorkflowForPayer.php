<?php

namespace App\Http\Requests\Workflow;

use App\Models\Company;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Auth;
use App\Models\Payer;

class WorkflowForPayer extends FormRequest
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
            'workflow_name' => ['required', 'string', Rule::in(app('App\ARP\Workflow\Repositories\WorkflowTemplateRepository')->lookUpWorkflowNames($companyId, 'Payer'))],
            'payer_id' => 'required|integer|exists:payers,id',
            'description' => 'string',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $authUser = Auth::user();
        $payer = Payer::find($this->payer_id);
        if ($authUser->isAdmin()){
            $this->isUserAndResidentBelongToOneCompany($validator, $authUser, $payer);
        }
    }

    /**
     * @param $validator
     * @param $authUser
     * @param $resident
     */
    public function isUserAndResidentBelongToOneCompany($validator, $authUser, $payer)
    {
        if($authUser->company_id != $payer->company_id){
            $validator->after(function ($validator) {
                $validator->errors()->add('company_id', __('validation.model_belong_to_other_company', ['name' => 'payer']));
            });
        }
    }

}
