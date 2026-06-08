<?php

namespace App\Http\Requests\Workflow\Template;

use App\Models\WorkflowTemplate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;
use Gate;

class WorkflowTemplatesUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('updateAll', 'App\Models\WorkflowTemplate');
        if (!$response->allowed()) {
            throw new HttpResponseException(response()->json(['message' => $response->message()], $response->code()));
        }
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
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:workflow_templates,id,deleted_at,NULL,company_id,'.(!auth()->check() ? : auth()->user()->company_id),
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $this->checkingAllowingDeleteWorkflowTemplates($validator);
    }

    /**
     * @param $validator
     */
    public function checkingAllowingDeleteWorkflowTemplates($validator)
    {
        $requiredWorkflowTemplates = WorkflowTemplate::where('required', '!=', 0)->where('company_id', (!auth()->check() ? : auth()->user()->company_id))->get();

        $requiredWorkflowTemplates->each(function ($workflowTemplate) use($validator){
            if($this->ids && !in_array($workflowTemplate->id, $this->ids)){
                $validator->after(function ($validator) use($workflowTemplate) {
                    $validator->errors()->add('ids', __('validation.cant_delete_workflow_template', ['name' => $workflowTemplate->name]));
                });
            }
        });
    }
}
