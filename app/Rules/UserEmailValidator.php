<?php

namespace App\Rules;

use App\Models\User;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserEmailValidator implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $company_id = Auth::user()->company_id;
        $user = User::with(['child_users', 'parent_users'])->where('email', $value)->first();
        if ($user) {
            if ($user->company_id == $company_id) {
                return false;
            }

            if ($user->child_users->merge($user->parent_users)->where('company_id', $company_id)->count() > 0) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('validation.user_exist_in_company');
    }
}
