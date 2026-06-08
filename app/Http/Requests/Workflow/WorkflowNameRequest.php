<?php

namespace App\Http\Requests\Workflow;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Auth;

class WorkflowNameRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        if(!Auth::user()->company){
            throw new HttpResponseException(response()->json(['message' => __('validation.do_not_have_permissions')], 403));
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
            'type' => 'string|in:resident,balance,bucket',
            'filter_by_exist' => 'boolean',
            'resident_id' => 'integer|exists:residents,id',
            'assigned_me' => 'boolean',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
    }
}
