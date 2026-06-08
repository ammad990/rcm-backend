<?php

namespace App\Policies;

use Auth;
use App\Models\User;

use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class AttachFilePolicy
{
    use HandlesAuthorization;

    public function getTask(User $user)
    {
        return ($user->id == Auth::user()->id) ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    public function cleanTask(User $user)
    {
        return ($user->id == Auth::user()->id) ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }
}
