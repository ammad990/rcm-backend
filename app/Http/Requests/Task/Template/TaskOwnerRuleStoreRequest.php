<?php

namespace App\Http\Requests\Task\Template;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class TaskOwnerRuleStoreRequest extends FormRequest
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
        $rules = [
            'new_rule' => 'required|string',
            'report_id' => 'integer|in:'.implode(',', (auth()->check() ? auth()->user()->company->reports->pluck('id')->toArray() : [])),
        ];

        //We should not check the name when creating owner rule for 'user' or 'position'
        if( !in_array(Request::input('owner_type'), ['user', 'position']) ){
            $rules['name'] = 'required|string|min:3|unique:task_owner_rules,name,,,company_id,'.(!auth()->check() ? : auth()->user()->company_id);
        }

        return $rules;
    }
}
