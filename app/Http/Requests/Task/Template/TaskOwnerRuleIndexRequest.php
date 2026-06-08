<?php

namespace App\Http\Requests\Task\Template;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class TaskOwnerRuleIndexRequest extends FormRequest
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
            'search' => 'string',
            'report_id' => 'integer|exists:reports,id,company_id,'.(!auth()->check() ? : auth()->user()->company_id),
            'active' => 'boolean',
            'attached_to' => 'string|in:'.implode(',', app('App\ARP\Workflow\Services\WorkflowTemplateService')->getListAttachedTo()),
        ];
    }
}
