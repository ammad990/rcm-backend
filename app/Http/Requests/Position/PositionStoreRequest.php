<?php

namespace App\Http\Requests\Position;

use Illuminate\Foundation\Http\FormRequest;
use Gate;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;

class PositionStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('create', 'App\Position'); 
        if ($response->allowed()) {
            return false; 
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
            //
            'name' => Rule::unique('company_position')->where(fn (Builder $query) => $query->where('company_id', $companyId))
        ];
    }
}