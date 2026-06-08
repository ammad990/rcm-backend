<?php
namespace App\Imports;


use Log as MessageLog;
use App\Models\Report;
use App\Models\Import;
use App\Models\Resident;
use App\Models\Workflow;
use App\Models\Staff;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Exception;

use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use App\Notifications\NewFacilityNotification;
use App\Jobs\Notifications\WorkflowsAssignedNotificationJob;

abstract class AbstractReportImport implements ToCollection, WithValidation
{
    private $companyRepository;
    protected $facilityRepository;
    protected $residentRepository;
    private $workflowTemplateRepository;
    protected $balanceRepository;
    protected $workflowService;

    protected $company;
    protected $import;
    protected $report;
    protected $workflowTemplates;

    protected $facilities = [];
    protected $residents = [];
    private $payerTypes = [];
    protected $payers = [];
    protected $staff = [];
    protected $reportsSkipRows = ['EmrNotes'];

    protected $currentRow;

    static $csvHeaders;

    /**
     * AbstractReportImport constructor.
     * @param $reportId
     * @param $importId
     */
    public function __construct($reportId, $importId)
    {
        $this->companyRepository = app('App\ARP\Company\Repositories\CompanyRepository');
        $this->facilityRepository = app('App\ARP\Facility\Repositories\FacilityRepository');
        $this->residentRepository = app('App\ARP\Resident\Repositories\ResidentRepository');
        $this->workflowTemplateRepository = app('App\ARP\Workflow\Repositories\WorkflowTemplateRepository');
        $this->workflowService = app('App\ARP\Workflow\Services\WorkflowService');
        $this->payerTypeRepository = app('App\ARP\Payer\Repositories\PayerTypeRepository');
        $this->payerRepository = app('App\ARP\Payer\Repositories\PayerRepository');
        $this->staffRepository = app('App\ARP\Staff\Repositories\StaffRepository');
        $this->balanceRepository = app('App\ARP\Balance\Repositories\BalanceRepository');

        $this->import = Import::find($importId);
        $this->getCompany();
        $this->report = $this->company->reports()->where(['report_id' => $reportId])->first();
        $this->getWorkflowTemplates();
    }

    /**
     * @param \Throwable $e
     */
    public function onError(\Throwable $e) {}

    /**
     * @return array
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * @param Collection $rows
     * @throws Exception
     */
    abstract public function collection(Collection $rows);

    /**
     * @param $row
     * @param $facility
     * @return mixed
     */
    protected function createResident($row, $facility) {
        return null;
    }

    /**
     * @param $row
     * @param $resident
     * @return mixed
     */
    protected function updateResident($row, $resident, $facility){
        return $resident;
    }

    protected function afterImport()
    {
        $this->sendWorkflowsAssignedNotifications();
        $this->import->update(['state' => Import::STATE_FINISH_IMPORT]);
    }

    /**
     * @param $rows
     * @param $nameIndex
     * @param $codeIndex
     * @return bool
     */
    protected function facilitiesValidation($rows, $nameIndex, $codeIndex)
    {
        $facilities = [];
        $this->facilities = $this->company->facilities()->get();
        if ($this->facilities->isEmpty()) {
            return true;
        }
        if(!is_numeric($nameIndex) && !is_numeric($codeIndex)) return false;

        foreach ($rows as $index => $row) {
            if($index > 0) {
                $facilityKey = null;
                $conditions = [
                    'company_id' => $this->company->id
                ];

                if(is_numeric($nameIndex)) {
                    $conditions['name'] = $row[$nameIndex];
                    $facilityKey .= $row[$nameIndex];
                }

                if(is_numeric($codeIndex)) {
                    $conditions['code'] = $row[$codeIndex];
                    $facilityKey .= '_'.$row[$codeIndex];
                }

                if($facilityKey && !Arr::has($facilities, $facilityKey)) {
                    $facilities[$facilityKey] = $this->facilityRepository->getWhere($conditions);
                }
            }
        }

        if(count(array_filter(array_values($facilities))) == 0){
            $message = __('exception.file_facilities_invalid', [
                'current_report_name' => str_replace(['../reports/', './reports/'], '', $this->import->file_name),
            ]);
            $this->storeReportImportError($message);
            return false;
        }
        return true;
    }

    /**
     * @param $name
     * @return mixed
     */
    protected function getFacilityByCode($code, string $name = 'New Facility')
    {
        $code = trim($code);
        $name = trim($name);

        /* Case 1
        *  Look up the facility by code and name
        */
        $facilityByCode = collect($this->facilities)->firstWhere('code', $code);
        $facilityByName = collect($this->facilities)->firstWhere('name', $name);

        /* Case 2
        * If the Facility exists with the same name, company_id, and code return object
        */
        if ($facilityByCode && $facilityByName) {
            return $facilityByCode;
        }
        /* Case 3
        * If the Facility exists with the same name and company_id, but the code is different
        * Update the Facility Code.
        */
        if ($facilityByName && $facilityByName->code != $code) {
            $oldCode = $facilityByName->code;
            $facilityByName->code = $code;
            $this->facilityRepository->save($facilityByName);
            $this->facilities[$code] = $facilityByName;
            //Update Resident Facility codes for all existing residents
            $this->updateResidentFacilityCode($this->facilities[$code], $oldCode);
            return $facilityByName;
        }

        /* Case 4
        * If the Facility exists with the same company_id and code, but the name is different
        * Update Facility Name.
        */
        if ($facilityByCode && $facilityByCode->name != $name) {
            $facilityByCode->name = $name;
            $this->facilityRepository->save($facilityByCode);
            $this->facilities[$code] = $facilityByCode;
            return $facilityByCode;
        }

        /* Case 5
        * If the Facility doesn’t exist with code or name, create it.
        */
        if (!$facilityByCode && !$facilityByName) {
            $newFacility = $this->facilityRepository->createNew([
                'name' => $name,
                'code' => $code,
                'company_id' => $this->company->id,
            ]);
            $this->facilityRepository->save($newFacility);
            $this->facilities[$code] = $newFacility;
            new NewFacilityNotification($newFacility);
            return $newFacility;
        }
        return $facilityByCode;
    }

    /**
     * @param $name
     * @return mixed
     */
    protected function getFacilityByName($name)
    {
        $name = trim($name);

        if(!Arr::has($this->facilities, $name)){
            $this->facilities[$name] = $this->facilityRepository->getWhere([
                'name' => $name,
                'company_id' => $this->company->id
            ]);
            if(!$this->facilities[$name]) {
                $this->facilities[$name] = $this->facilityRepository->createNew([
                    'name' => $name,
                    'company_id' => $this->company->id,
                ]);
                $this->facilityRepository->save($this->facilities[$name]);
                new NewFacilityNotification($this->facilities[$name]);
            }
        }
        return $this->facilities[$name];
    }

    protected function getResident($facility, $residentId, $row, $query = true)
    {
        $residentId = trim($residentId);
        $residentKey = $facility->code . '_' . $residentId;
        $resident = null;
        if (Arr::has($this->residents, $residentKey)) {
            $resident = $this->residents[$residentKey];
        } else {
            if ($query) {
                $resident = Resident::firstWhere([
                    'facility_code_resident_id' => $residentKey,
                    'company_id' => $this->company->id,
                ]);
                if ($resident) {
                    $this->residents[$residentKey] = $resident;
                }
            }
        }
        if (!$resident) {
            $resident = $this->createResident($row, $facility);
            $this->residents[$residentKey] = $resident;
        } else {
            $resident = $this->updateResident($row, $resident, $facility);
            $this->residents[$residentKey] = $resident;
        }
        return $resident;
    }

    private function getCompany()
    {
        $this->company = $this->companyRepository->getBy('id', $this->import->company_id);
    }

    private function getWorkflowTemplates()
    {
        $this->workflowTemplates = $this->workflowTemplateRepository->getByTypeOfCreation($this->company->id, $this->report->id);
    }

    /**
     * @param $date
     * @return null|string
     */
    protected function formatData($date)
    {
        if($date){
//            return Carbon::instance(Date::excelToDateTimeObject($date))->toDateTimeString();
            return Carbon::createFromFormat('m/d/Y', $date)->toDateTimeString();
        }
        return Null;
    }

    /**
     * @param $date
     * @return null|string
     */
    protected function formatSlashDataToDate($date): ?string
    {
        if ($date) {
            try {
                return Carbon::createFromFormat('m/d/Y', $date)->toDateString();
            }catch (Exception $exception) {
                MessageLog::warning($exception->getMessage());
                return null;
            }
        }

        return Null;
    }

    /**
     * @param $rows
     * @return bool
     */
    protected function fileValidation($rows, $headerRowNumber = 0)
    {
        $this->import->update(['rows' => $rows->count()]);
        if(!$this->fileValidationStructure($rows[$headerRowNumber])){
            return false;
        }

        $this->import->update(['error' =>NULL]);
        return true;
    }

    /**
     * @param $headers
     * @return bool
     */
    protected function fileValidationStructure($headers)
    {
        $headers = array_map(function($value){return trim($value);}, $headers->toArray());
        if ($this->report->code == Report::OPTIMA_THERAPY_REPORT_CODE){
            $this->report = Report::find($this->report->id);
        }
        $headersForValidation = array_slice($headers, 0, count($this->report->columns[0]));

//        dump(serialize($headersForValidation) != serialize($this->report->columns));
//        dump($headers);
//        dd(array_diff($headers, $this->report->columns[0]));
//        if(count(array_diff($headers, $this->report->columns))){

        $validationResults = [];
        foreach ($this->report->columns as $columns) {
            $validationResults[] = serialize($headersForValidation) == serialize($columns);
        }
        if(!in_array(true, $validationResults)){
            $message = __('exception.file_structure_invalid', [
                'current_report_name' => str_replace(['../reports/', './reports/'], '', $this->import->file_name),
            ]);
            $this->storeReportImportError($message);
            return false;
        } else $this->report->columns = $this->report->columns[array_search(true, $validationResults)];
        return true;
    }

    /**
     * @param $rows
     * @param $rowsPercentLimit
     * @return bool
     */
    protected function fileValidationCountRows($rows, $rowsPercentLimit)
    {
        $lastImportedFile = Import::where([
            'name' => $this->import->name,
            'state' => 1,
            'company_id' => $this->company->id])
            ->whereNotNull('rows')
            ->orderBy('created_at', 'desc')
            ->take(1)
            ->first();

        $diffRowsPercent = $lastImportedFile ? floor(abs(100 - ($rows->count()*100/($lastImportedFile ? $lastImportedFile->rows : $rows->count())))) : 0;
        //We will skip EmrNotes because its rows can be less or more depends on number of notes on daily basis
        if (!in_array($this->import->name, $this->reportsSkipRows) && $diffRowsPercent > $rowsPercentLimit) {
            $message = __('exception.file_count_rows_invalid', [
                'current_report_name' => str_replace(['../reports/', './reports/'], '', $this->import->file_name),
                'previous_report_name' => str_replace(['../reports/', './reports/'], '', $lastImportedFile->file_name),
                'percent' => $diffRowsPercent,
            ]);
            $this->storeReportImportError($message);
            return false;
        }
        return true;
    }

    /**
     * @param $message
     */
    protected function storeReportImportError($errorMessage)
    {
        $this->import->update(['error' => $errorMessage]);
    }

    protected function getResidentId($residentData)
    {
        preg_match('#\((.*?)\)#', $residentData, $matches);
        return $matches[1];
    }

    protected function isTimeFor($event)
    {
        $startTime = Carbon::now()->toDateString().' '.$this->report->pivot->update_start_time;

        if(Carbon::now()->gte($startTime)){
            $minutesFromStartTime = Carbon::now()->diffInMinutes($startTime);
            $addMinutes = $this->report->pivot->update_interval_m > 0 ? $this->report->pivot->update_interval_m * floor($minutesFromStartTime / $this->report->pivot->update_interval_m) : 0;
            $startTimeOfPeriod = Carbon::parse($startTime)->addMinutes($addMinutes);
            $endTimeOfPeriod = Carbon::parse($startTime)->addMinutes($addMinutes + $this->report->pivot->update_interval_m);
            $countUpdatesByPeriod = Import::where([
                'company_id' => $this->company->id,
                'name' => $this->import->name,
                'state' => 1,
            ])
                ->where('event', 'like', "%$event%")
                ->whereBetween('created_at',[$startTimeOfPeriod, $endTimeOfPeriod])
                ->count();
            return $countUpdatesByPeriod ? false : true;
        }
        return false;
    }

    protected function sendWorkflowsAssignedNotifications()
    {
        $workflows = Workflow::where('email_sent', false)->where('company_id', $this->import->company_id)->get();
        if($workflows->count()) {
            Workflow::whereIn('id', $workflows->pluck('id'))->update(['email_sent' => true]);
            WorkflowsAssignedNotificationJob::dispatch($workflows)
                ->onConnection('database')
                ->onQueue('company'. $this->import->company_id);
        }
    }
    /**
     * @param $payerTypeName
     * @return mixed
     */
    protected function getPayerType($payerTypeName)
    {
        $payerTypeName = trim($payerTypeName);
        if(Arr::has($this->payerTypes, $payerTypeName)){
            return $this->payerTypes[$payerTypeName];
        } else {
            return $this->payerTypes[$payerTypeName] = $this->payerTypeRepository->updateOrCreate(
                ['name' => trim($payerTypeName), 'company_id' => $this->company->id],
                []
            );
        }
    }

    /**
     * @param $payerType
     * @param $code
     * @param $code2
     * @param $desc
     * @param $account
     * @return mixed
     */
    protected function getPayer($payerType, $code, $code2, $desc, $account)
    {
        if(Arr::has($this->payers, $payerType.'_'.$code.'_'.$code2.'_'.$desc)){
            return $this->payers[$payerType.'_'.$code.'_'.$code2.'_'.$desc];
        } else {
            return $this->payers[$payerType.'_'.$code.'_'.$code2.'_'.$desc] = $this->payerRepository->updateOrCreate(
                [
                    'company_id' => $this->company->id,
                    'code' => trim($code),
                    'desc' => trim($desc),
                ],
                [
                    'code' => trim($code),
                    'desc' => trim($desc),
                ]
            );

        }
    }
        /**
     * @param $code
     * @param $code2
     * @return mixed
     */
    protected function getPayerByCode($code, $code2)
    {

        $payer = $this->payerRepository->getLast([
            'company_id' => $this->company->id,
            'code' => $code,
            'code2' => $code2
        ]);
        return $payer;
    }
    /**
     * @param $staffId
     * @param $firstName
     * @param $lastName
     * @param $active
     * @param $email
     * @param $type
     * @return mixed
     */
    protected function getStaff($staffId, $firstName, $lastName, $email, $active, $type)
    {
        if(!$staffId || strtolower($type) !== strtolower(Staff::STAFF_TYPE)){
            return null;
        }
        if(!Arr::has($this->staff, $staffId)){
            $this->staff[$staffId] = $this->staffRepository->getWhere([
                'staff_id' => $staffId,
                'company_id' => $this->company->id
            ]);
            if(!$this->staff[$staffId]){
                $this->staff[$staffId] = $this->staffRepository->createNew([
                    'staff_id' => $staffId,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'active' => $active ? $active : 0,
                    'company_id' => $this->company->id,
                ]);
                $this->staffRepository->save($this->staff[$staffId]);
            }
        }
        return $this->staff[$staffId];

    }
    /**
     * @param $facilityId
     * @param $residentId
     * @param $payerId
     * @return mixed
     */
    protected function getBalanceWithPayer($facilityId, $residentId, $payerId)
    {
        $balance = $this->balanceRepository->getFirst([
            'company_id' => $this->company->id,
            'facility_id' => $facilityId,
            'resident_id' => $residentId,
            'payer_id' => $payerId
        ]);
        $balance = $balance ? $balance: null;
        return $balance;
    }
    /**
     * @param $payerName
     * @return payer
     */
    protected function getPayerByName($payer)
    {
        $payer = $this->payerRepository->getFirst([
            'company_id' => $this->company->id,
            'desc' => $payer
        ]);
        $payer = $payer ? $payer: null;
        return $payer;
    }
    protected function updateResidentFacilityCode($facility, $oldCode)
    {
        $residents = Resident::where('facility_id', $facility->id)
            ->where('company_id', $this->company->id)
            ->get();
        if ($residents->isEmpty()) {
            return;
        }
        foreach ($residents as $resident) {
            if($resident && $resident->id) {
            $code = $facility->code . "_" . $resident->resident_id;
            $update = ['facility_code_resident_id' => $code];
            $residentOldCode = $oldCode. "_" . $resident->resident_id;
            // Check if resident is created for Facaility Resident with same code
            if($resident->resident_id == $oldCode && $residentOldCode == $resident->facility_code_resident_id) {
                $facilityResidentCode = $facility->code."_".$facility->code;
                $update = ['facility_code_resident_id' => $facilityResidentCode, 'resident_id' => $facility->code];
            }
            $resident->update($update);
                if (isset($this->residents[$residentOldCode])) {
                    // Remove the resident with the old code from the collection
                    if ($this->residents instanceof Collection) {
                        $this->residents->forget($residentOldCode);
                    } else {
                        unset($this->residents[$residentOldCode]);
                    }
                    // Add the updated resident with the new code to the collection
                    $this->residents[$code] = $resident;
                }
            }
        }
    }
    /**
     * We are saving balance before updating new balances values
     * We need to store total, current and bucket values
     * This is related to AW-4221 where we need to compare old and current values
     * @param $balance
    */
    public function updatePreviousBalance($balance) {
        $attributes = $balance->toArray();
        $jsonObject = json_encode($attributes);
        $filteredAttributes = array_filter($attributes, function ($key) {
            return preg_match('/^(bucket_|total|current)/', $key);
        }, ARRAY_FILTER_USE_KEY);
        $jsonObject = json_encode($filteredAttributes);
        $balance->balance_difference = $jsonObject;
        $balance->save();
    }
}
