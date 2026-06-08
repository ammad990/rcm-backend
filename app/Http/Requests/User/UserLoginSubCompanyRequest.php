<?php

namespace App\Http\Requests\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Gate;
use Auth;

class UserLoginSubCompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('subCompanyLogin', User::class);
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
            'company_name' =>  'required|string',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $companies = Auth::user()->child_users->pluck('company')->merge(Auth::user()->parent_users->pluck('child_users')->flatten()->pluck('company'));

        if(!$companies->contains('name', $this->company_name)){
            $validator->after(function ($validator) {
                $validator->errors()->add('company_name', __('validation.do_not_have_permissions_to_company'));
            });
        }
    }
}
