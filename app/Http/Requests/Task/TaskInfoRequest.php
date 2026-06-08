<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskInfoRequest extends FormRequest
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
            'categories' => 'array',
            'categories.*' => 'string|in:Balance Notes,Bucket Notes,Resident Notes,EMR Notes,Task Notes,Task Logs,Workflow logs,Bucket logs,Bucket attachments,Balance attachments,Task Attachments,WorkflowTaskNotes,WorkflowTaskAttachments',
            'search' => 'string|nullable'
        ];
    }
}
