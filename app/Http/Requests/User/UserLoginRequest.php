<?php

namespace App\Http\Requests\User;

use App\Models\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserLoginRequest extends FormRequest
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
            'email' => 'required|email',
            'password' => 'required|string',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $user = User::where('email', $this->email)->get();

        if (!$user->count()) {
            $validator->after(function ($validator) {
                $validator->errors()->add('email', __('auth.failed'));
            });
            Log::error("Login attempt failed for {$this->email}");
        } else if (!Hash::check($this->password, $user->first()->password)) {
            $validator->after(function ($validator) {
                $validator->errors()->add('password', __('auth.failed'));
            });
            Log::error("Login attempt failed for {$this->email}", []);
        }
        return;
    }

}
