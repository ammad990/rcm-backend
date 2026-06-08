<?php

namespace App\Policies;

use App\Models\BucketNotes;
use App\Models\User;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class BucketNotesPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param User $user
     * @return Response
     */
    public function viewAny(User $user)
    {
        return $user->company && $user->hasRole() ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param User $user
     * @param BucketNotes $bucketNotes
     * @return Response
     */
    public function view(User $user, BucketNotes $bucketNotes)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @param BucketNotes $bucketNotes
     * @return Response
     */
    public function update(User $user, BucketNotes $bucketNotes)
    {
        return $user->id == $bucketNotes->user_id ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param BucketNotes $bucketNotes
     * @return Response
     */
    public function delete(User $user, BucketNotes $bucketNotes)
    {
        return $user->id == $bucketNotes->user_id ?
            Response::allow() : Response::deny(__('validation.do_not_have_permissions'), 403);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param BucketNotes $bucketNotes
     * @return Response
     */
    public function restore(User $user, BucketNotes $bucketNotes)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);;
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param BucketNotes $bucketNotes
     * @return Response
     */
    public function forceDelete(User $user, BucketNotes $bucketNotes)
    {
        return Response::deny(__('validation.do_not_have_permissions'), 403);;
    }
}
