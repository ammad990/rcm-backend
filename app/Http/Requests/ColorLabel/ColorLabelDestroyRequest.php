<?php

namespace App\Http\Requests\ColorLabel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Gate;

class ColorLabelDestroyRequest extends FormRequest
{
    public function rules()
    {
        return [];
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
