<?php

namespace App\Http\Requests\User;

use App\Models\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Gate;
use Auth;
class UserSoftDeleteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    private $userEmailArProactive = 'workflowsadmin@arproactive.com';
    public function authorize()
    {
        $response = Gate::inspect('delete', User::find($this->id));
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
            'id' => 'required|exists:users,id,deleted_at,NULL',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $user = User::find($this->id);
        if(!empty($user)) {
            $parent_emails = $user->parent_users()->pluck('email')->toArray();
            $userEmail = count($parent_emails) ? $parent_emails[0] : $user->email;
            if (($userEmail == $this->userEmailArProactive || in_array($this->userEmailArProactive, $parent_emails)) && $user->isAdmin()) {
                $validator->after(function ($validator) {
                    $validator->errors()->add('id', __('validation.cant_delete_main_tasks_admin_user'));
                });
            }            
        }
    }

    /**
     * @param $validator
     * @param $user
     */
    public function isDeletedUserMainTasksAdmin($validator, $user)
    {
        if($user->main_tasks_admin){
            $validator->after(function ($validator) {
                $validator->errors()->add('id', __('validation.cant_delete_main_tasks_admin_user'));
            });
        }
    }

    /**
     * @param $validator
     * @param $user
     */
    public function isDeletedUserMainTasksCreator($validator, $user)
    {
        $creatorsId = $this->rolesIdWhichHavePosition = App('App\ARP\Workflow\Repositories\DbWorkflowTemplateRepository')->getCreatorsIdForCompany($user->company_id);
        if(in_array($user->id, $creatorsId)){
            $validator->after(function ($validator) {
                $validator->errors()->add('id', __('validation.cant_delete_main_tasks_creator_user'));
            });
        }
    }
}
