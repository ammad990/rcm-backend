<?php

namespace App\Http\Requests\Workflow;

use Illuminate\Foundation\Http\FormRequest;

class WorkflowBulkDeleteRequest extends FormRequest
{

    public function __construct()
    {

    }

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'ids' => 'required|array',
            'ids.*' => 'exists:workflows,id',
            'delete_all_workflows' => 'required|boolean',
            'delete_for_all_users' => 'required|boolean',
        ];
    }
}
