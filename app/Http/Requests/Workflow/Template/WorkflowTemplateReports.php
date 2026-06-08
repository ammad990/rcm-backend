<?php

namespace App\Http\Requests\Workflow\Template;

use App\Models\Report;
use App\Models\TaskOwnerRule;
use App\Models\WorkflowTemplate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Auth;

class WorkflowTemplateReports extends FormRequest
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
            'workflow_type' => 'required|string',
            'attached_to' => 'required|string|in:'.implode(',', app('App\ARP\Workflow\Services\WorkflowTemplateService')->getListAttachedTo()),
        ];
    }
}
