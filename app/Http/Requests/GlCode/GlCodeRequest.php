<?php

namespace App\Http\Requests\GlCode;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Auth;
use App\Models\ExternalReport;
class GlCodeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $user = Auth::user();
        if (!$user || !$user->company) {
            throw new HttpResponseException(
                response()->json(['message' => __('validation.do_not_have_permissions')], 403)
            );
        }

        $hasReports = ExternalReport::where('company_id', $user->company_id)->exists();
        if (!$hasReports) {
            throw new HttpResponseException(
                response()->json(['message' => __('validation.no_external_reports_found')], 403)
            );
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
        $rules = [
            'gl_codes' => 'required|array',
            'gl_codes.*' => 'string'
        ];
        return $rules;
    }
}
