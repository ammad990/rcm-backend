<?php

namespace App\Http\Requests\Workflow\Template;

use Illuminate\Foundation\Http\FormRequest;

class WorkflowTemplatesIndexRequest extends FormRequest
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
            'search' => 'string',
            'attached_to' => 'string|in:'.implode(',', app('App\ARP\Workflow\Services\WorkflowTemplateService')->getListAttachedTo()),
            'report_id' => 'integer|exists:reports,id,company_id,'.$companyId,
            'creator_id' => 'integer|exists:users,id,company_id,'.$companyId,
        ];
    }
}
