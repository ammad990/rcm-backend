<?php

namespace App\Http\Requests\Position;

use Gate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PositionsAttachUsersRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('attachUsers', 'App\Position');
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
        $companyId = (!auth()->check() ? : auth()->user()->company_id);
        return [
            'positions' => 'required|array',
            'positions.*.position_id' => 'required|integer|exists:company_position,position_id,company_id,'.$companyId,
            'positions.*.facilities' => 'required|array',
            'positions.*.facilities.*.facility_id' => 'required|integer|exists:facilities,id,enabled,1,company_id,'.$companyId,
            'positions.*.facilities.*.users' => 'array',
            'positions.*.facilities.*.users.*' => 'integer|exists:users,id,deleted_at,NULL,company_id,'.$companyId,
        ];
    }
}
