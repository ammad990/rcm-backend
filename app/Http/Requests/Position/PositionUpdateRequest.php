<?php

namespace App\Http\Requests\Position;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PositionUpdateRequest extends FormRequest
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
        $companyId = (!auth()->check() ? : auth()->user()->company_id);
        $position = $this->route('position');
        return [
            //
            'name' => Rule::unique('company_position')->where(fn (Builder $query) => $query->where('company_id', $companyId)->where('position_id', '!=', $position->id))->ignore($this->route('position'))
        ];
    }
}