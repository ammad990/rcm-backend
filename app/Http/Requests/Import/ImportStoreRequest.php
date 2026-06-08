<?php

namespace App\Http\Requests\Import;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Gate;

class ImportStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('create', 'App\Import');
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
            'report_name' => 'required|string|exists:reports,report_name|
                in:Optima_Therapy,ARAgingReport,Enterprise_Action_Summary,DetailedCensusReportNew,ARAgingKlein,CentralReachContacts,KleinCensusReport,CentralReachAuthorizationsReport,PCC-UB-Claims-Stuck-In-Trials,FacilityAddressImport,PCC-UB-Claims-In-Edit-Submit,PCC-UB-Claims-Not-Generated,ARAging24Report,CentralReachReceivablesWithBucketsByDateOfService,ResidentListReport,EmrNotes',
            'report' => 'required|file|mimes:xls,xlsx,csv,txt',
        ];
    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        if($this->report_name) {
            $this->isUserCompanyHasReport($validator);
        }
    }

    /**
     * @param $validator
     */
    public function isUserCompanyHasReport($validator)
    {
        $reportAttached = Report::where(['report_name' =>  $this->report_name])
            ->whereHas('companies', function($q){
                $q->where('company_id', auth()->user()->company_id);
            })->count();
        if(!$reportAttached){
            $validator->after(function ($validator) {
                $validator->errors()->add('report_name', __('validation.report_not_related_with_company'));
            });
        }
    }
}
