<?php

namespace App\Http\Requests\Task;

use App\Models\Facility;
use App\Models\Setting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Auth;
use Gate;

class TaskIndexRequest extends FormRequest
{
    protected $taskStatusesName;

    /**
     * TaskIndexRequest constructor.
     */
    public function __construct()
    {
        $this->taskStatusesCode = auth()->check() ? App('App\ARP\Task\Services\TaskStatusesService')->getStatuses()->pluck('status.code')->toArray() : [];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $response = Gate::inspect('viewAny', 'App\Task');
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
            'page' => 'numeric',
            'per_page' => 'numeric',
            'owner' => 'string',
            'resident' => 'string',
            'detail' => 'string',
            'task' => 'string',
            'description' => 'string',
            'workflow' => 'string',
            'workflows' => 'array',
            'workflows.*' => [
                'nullable',
                    function ($attribute, $value, $fail) use ($companyId) {
                        if (!is_array($value)) {
                            $value = [$value];
                        }
                        $workflowExists = DB::table('workflow_templates')
                            ->where('company_id', $companyId)
                            ->whereIn('name', $value)
                            ->exists();

                        if (!$workflowExists) {
                            return response()->json([]);
                        }
                    },
            ],
            'statuses' => 'array',
            'statuses.*' => ['integer',  Rule::in($this->taskStatusesCode)],
            'resident_id' => 'integer',
            'facilities.*' => [
                'integer',
                function ($attribute, $value, $fail) {
                    if ($value != -1 && !Facility::where('id', $value)->exists()) {
                        $fail(__('validation.exists', ['attribute' => 'facility id']));
                    }
                }
            ],
            'search' => 'string',
            'sorting_id' => 'integer|exists:settings,id,category_name,inbox-sorting,company_id,'.$companyId,
        ];
    }

//    /**
//     * Prepare the data for validation.
//     *
//     * @return void
//     */
//    protected function prepareForValidation()
//    {
//        if($this->statuses){
//            $statuses = [];
//            foreach ($this->statuses as $key => $value){
//                $statuses[$key] = ucfirst($value);
//            }
//            $this->merge([
//                'statuses' => $statuses,
//            ]);
//        }
//    }

    /**
     * @param $validator
     */
    public function withValidator($validator)
    {
        $authUser = Auth::user();

        if($this->facilities && $authUser->isAdmin()){
            $this->isUserAndFacilityBelongToOneCompany($validator, $authUser);
        }
        elseif($this->facilities && $authUser->isStaff()){
            $this->isUserBelongToThisFacility($validator, $authUser);
        }
        if($this->inbox_sorting_id){
            $this->isValidSortingId($validator);
        }
    }

    /**
     * @param $validator
     * @param $authUser
     */
    private function isUserAndFacilityBelongToOneCompany($validator, $authUser)
    {
        foreach ($this->facilities as $key => $facilityId) {
            $facility = Facility::find($facilityId);
            if($facility && $authUser->company_id != $facility->company_id){
                $validator->after(function ($validator) use($key) {
                    $validator->errors()->add('facility['.$key.']', __('validation.cant_get_of_other', ['get' => 'data', 'from' => 'company']));
                });
            }
        }
    }

    /**
     * @param $validator
     * @param $authUser
     */
    private function isUserBelongToThisFacility($validator, $authUser)
    {
        $facilityIds = $authUser->facilities()->get()->pluck('id')->toArray();
        $facilityIds[] = App('App\ARP\Task\Services\TaskService')->getNoFacility();
        foreach ($this->facilities as $key => $facilityId) {
            if(!in_array($facilityId, $facilityIds)){
                $validator->after(function ($validator)  use($key) {
                    $validator->errors()->add('facility['.$key.']', __('validation.cant_get_of_other', ['get' => 'data', 'from' => 'facility']));
                });
            }
        }
    }

    /**
     * @param $validator
     */
    private function isValidSortingId($validator)
    {
        $settings = Setting::firstWhere([
            'category_name'=> Setting::CATEGORY_INBOX_SORTING,
            'company_id'=> Auth::user()->company_id,
            'id' => $this->inbox_sorting_id
        ]);

        if(!$settings){
            $validator->after(function ($validator) {
                $validator->errors()->add('inbox_sorting_id', __('validation.exists', ['attribute' => 'id']));
            });
        }
    }
}
