<?php

namespace App\Http\Requests\Workflow\Template;

use Illuminate\Foundation\Http\FormRequest;

class DevelopmentRulesIndexRequest extends FormRequest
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
            'attached_to' => 'string|in:'.implode(',', app('App\ARP\Workflow\Services\WorkflowTemplateService')->getListAttachedTo()),
        ];
    }
}
