<?php

namespace App\Http\Requests\Workflow;

use App\Models\Resident;
use App\Models\Balance;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Auth;

class WorkflowForBalance extends FormRequest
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
        $type = 'balance';
        if($this->bucketType && $this->bucketType!=='balance'){
            $type='bucket';
        }
        return [
            'workflow_name' => ['required', 'string', Rule::in(app('App\ARP\Workflow\Repositories\WorkflowTemplateRepository')->lookUpWorkflowNames($companyId, $type))],
            'balance_id' => 'required|integer|exists:balances,id,deleted_at,NULL,company_id,'.$companyId,
            'description' => 'string',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $authUser = Auth::user();
        $balance = Balance::find($this->balance_id);
        if($balance && $authUser->isAdmin()){
            $resident = Resident::find($balance->resident_id);
            $this->isUserAndBalanceBelongToOneCompany($validator, $authUser, $resident);
        }
    }

    /**
     * @param $validator
     * @param $authUser
     * @param $resident
     */
    public function isUserAndBalanceBelongToOneCompany($validator, $authUser, $resident)
    {
        if($authUser->company_id != $resident->company_id){
            $validator->after(function ($validator) {
                $validator->errors()->add('balance_id', __('validation.model_belong_to_other_company', ['name' => 'balance']));
            });
        }
    }
}
