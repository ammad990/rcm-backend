<?php

namespace App\Http\Requests\ColorLabel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Gate;

class ColorLabelRequest extends FormRequest
{
    public function rules()
    {
        return [
            'hex_color' => 'required|string',
            'label' => 'nullable|string'
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $colorLabelService = app('App\ARP\ColorLabelLog\ColorLabelLogService');
        $colorLabelService->UserCanAccessColor($validator);
    }
}
