<?php
namespace App\ARP\Workflow\Services;

use App\Models\WorkflowSettings;
use App\Models\WorkflowTemplate;
use App\Models\Report;
use App\Models\TestWorkflowFiles;
use App\Models\Facility;
use App\ARP\Workflow\Repositories\WorkflowBuilderRepository;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelReaderType;
use App\Traits\TableFilters;
use Carbon\Carbon;
use Cache;
use Auth;
use Illuminate\Support\Arr;
use DB;
use Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;


class WorkflowBuilderService
{
    /**
     * @var WorkflowTemplateRepository
     */
    protected $workflowBuilderRepository;
    protected $settings;
    protected $isDatabaseWorkflow = false;
    protected $rulesMatch;

    /**
     * @param WorkflowService $workflowService
     */
    public function __construct(
        WorkflowBuilderRepository $workflowBuilderRepository
    ) {
        $this->workflowBuilderRepository = $workflowBuilderRepository;
    }
    public function convertRules($settings) {
            $this->settings = $settings;
            $rules = json_decode($settings->rules, true);
            $rules = $this->rulesToARP($rules);
            return $rules;
    }
    public function rulesToARP($rules) {
        $transformedData = [
        'rule' => strtoupper($rules[0]['condition']),
        'conditions' => $this->transformRules($rules[0]['items'])
        ];
        $transformedData = $this->addScheduleSettings($transformedData);
        return $transformedData;
    }
    public function detailsToARP($details) {
        $detailArray = [];
        foreach ($details as $item) {
            $key = $item['fieldCSV'];
            if ($item['inputType'] =='date') {
                $value = $this->formatDate($item['inputField']);
            } else {
                $value = $item['inputField'];
            }
            $detailArray[$key] = $value;
        }
        return implode(',', array_map(fn($key, $value) => "$key: $value", array_keys($detailArray), $detailArray));
    }

    public function translateCondition($condition) {
        switch ($condition) {
            case 'contains':
                return $this->getContainConditions('contains');
            case 'no_contains':
                return $this->getContainConditions('no_contains');
            case 'equals':
                return '=';
            case 'not_equal':
                return '!=';    
            case 'less_than':
                return '<';
            case 'less_than_equal_to':
                return '<=';    
            case 'greater_than':
                return '>';
            case 'greater_than_equal_to':
                return '>=';
            case 'between':
                return '<=>';
            default:
                return $condition;
        }
    }
    public function determineRule($mapping) {
        switch ($mapping) {
            case 'text':
                return 'OR';
            case 'date':
                return 'date';
            case 'number':
                return 'AND';
            default:
                return 'AND';
        }
    }
    public function convertTextToArray($value) {
        return strpos($value, ',') !== false ? array_map('trim', explode(',', $value)) : [$value];
    }
    public function formatDate($value) {
        return Carbon::parse($value)->format('m/d/Y');
    }
    public function addScheduleSettings($data) {
        if($this->settings->trigger_type != WorkflowSettings::AR_EMR_TRIGGER){
            $data['cron_job_set'] = true;
            $buckets = $this->settings->bucket;
        if($buckets) {
            $bucket = $this->transformBuckets(json_decode($buckets)); 
        }else {
            $bucket = ['total'];
        }
        $bucketCondition = [
            'column' => $bucket[0],
            'rule' => 'OR',
            'equal' => '=',
            'values' => $bucket,
            'table' => 'bucket_type'
        ];
        array_unshift( $data['conditions'], $bucketCondition );
        }
        if($this->settings->workflow_type == WorkflowSettings::SCHEDULED_TRIGGER){
            $data['daily'] = false;
        }
        return $data;
    }
    public function databaseWorkflow() {
        
        if($this->settings->workflow_type == WorkflowSettings::SCHEDULED_TRIGGER ||
         $this->settings->trigger_type == WorkflowSettings::AR_PROACTIVE_TRIGGER){
            $this->isDatabaseWorkflow =  true;
        }
        return $this->isDatabaseWorkflow;
    }
    public function getContainConditions($type) {
        if($this->settings->workflow_type == WorkflowSettings::SCHEDULED_TRIGGER ||
         $this->settings->trigger_type == WorkflowSettings::AR_PROACTIVE_TRIGGER){
            return ($type == 'contains') ? 'LIKE!!' : '!!LIKE';
        }else {
            return $type == 'contains' ? 'LIKE' : '! LIKE';
        }
        return $this->isDatabaseWorkflow;
    }
    public function getNotMapping($type) {
        if($this->settings->workflow_type == WorkflowSettings::SCHEDULED_TRIGGER ||
         $this->settings->trigger_type == WorkflowSettings::AR_PROACTIVE_TRIGGER){
            return ($type == 'no_contains') ? 'OR' : 'AND';
        }else {
            return $type == 'no_contains' ? 'AND' : 'AND';
        }
        return $this->isDatabaseWorkflow;
    }
    public function transformBuckets($buckets)
    {
        return array_map(fn($bucket) => preg_match('/\d/', $bucket) ? 'bucket_' . $bucket : $bucket, $buckets);
    }
    /*
    * These columns are used for sub queries with Having conditions
    */
    public function customConditions($column, $mapping, $condition) {
        $columns = ['color_duration', 'notes_duration', 'notes_counts'];
        $andMapping = ['no_contains', 'not_equal'];
        if (in_array($column, $columns)) {
            return 'HAVING';
        } else {
            if (in_array($condition, $andMapping)) {
                return $this->getNotMapping($condition);
            } else {
                return $this->determineRule($mapping);
            }
        }
    }
    public function transformRules($rules) {
        $conditions = [];

        foreach ($rules as $rule) {
            if ($rule['type'] == 'group') {
                $conditions[] = [
                    'rule' => strtoupper($rule['condition']),
                    'conditions' => $this->transformRules($rule['items'])
                ];
            } else if ($rule['type'] == 'filter') {
                $value = $rule['value'];
                if ($rule['mapping'] == 'text') {
                    $value = $this->convertTextToArray($value);
                } else if ($rule['mapping'] == 'date') {
                    $value = $this->formatDate($value);
                }
                $valueKey = 'values';
                if($rule['mapping'] =='date') {
                    $valueKey = 'value';
                }
                $ruleCode = $rule['rule_code'] ?? 0;
                $condition = [
                    'column' => $rule['csv'],
                    'rule' => $this->customConditions($rule['csv'], $rule['mapping'], $rule['condition']),
                    'equal' => $this->translateCondition($rule['condition']),
                    'rule_code' => $ruleCode,
                    $valueKey => $value
                ];
                $this->rulesMatch[] = ['rule_code'=>$ruleCode, 'matched' =>true];
                if($this->databaseWorkflow()) {
                    $condition['table'] = $rule['table'] ?? '';
                }

                $conditions[] = $condition;
            }
        }

        return $conditions;
    }
        /**
    * @param $scheduler Object
    * @return Schedule
    */
    public function automateWorkflowSchedule($scheduler) {
        $workflowSchedules = WorkflowSettings::select(
            'workflow_settings.workflow_type',
            'workflow_settings.trigger_type',
            'workflow_settings.settings',
            'workflow_templates.code',
            'workflow_templates.attached_to',
            'workflow_templates.company_id',
            'workflow_templates.id',
            'companies.external_id'
            )
            ->join('workflow_templates', 'workflow_settings.workflow_template_id', '=', 'workflow_templates.id')
            ->join('companies', 'companies.id', '=', 'workflow_templates.company_id')
            ->where('workflow_settings.workflow_type', 'scheduled-trigger')
            ->where('workflow_templates.state', 1)
            ->whereNull('workflow_templates.deleted_at')
            ->get();
        foreach($workflowSchedules as $template){
            if(!$template->settings){
                continue;
            }
            try{
                 $this->getScheduleSettings($scheduler, $template);
            }catch (Exception $e) {
                 Log::alert($e);
            }
        }
    }
    /**
    * @param $scheduler Object
    * @param $Workflow Template
    */
    public function getScheduleSettings($scheduler, $template){
        $settings = json_decode($template->settings);
        $triggerFor = $this->getScheduleAttached($template);
        $time = $this->convertTo24HourFormat($settings->time);
        $timezone = WorkflowSettings::EST_TIMEZONE;
        switch ($settings->type) {
            case 'daily':
                    $scheduler->command($triggerFor)->dailyAt($time)->timezone($timezone);
                break;
            case 'weekly':
                foreach ($settings->days as $day) {
                    $days[] = $this->getDayNumber($day);
                }
                    $scheduler->command($triggerFor)->weeklyOn($days, $time)->timezone($timezone);
                break;
            case 'monthly':
                $days = $settings->days;
                $days = $this->validateDays($days);
                if($days){
                    foreach ($days as $day) {
                        $scheduler->command($triggerFor)->monthlyOn($day, $time)->timezone($timezone);
                    }
                }
                break;
            case 'annually':
                $day = $settings->days;
                $month = $this->getMonthNumber($settings->month);
                $scheduler->command($triggerFor)->yearlyOn($month, $day, $time)->timezone($timezone);
                break;
        }
    }
    /**
    * @param $Workflow Template
    */
    private function getScheduleAttached($template){
        $companyCode = $template->external_id;
        $templateCode = $template->code;
        if($template->workflow_type == WorkflowSettings::SCHEDULED_TRIGGER) {
            if($template->attached_to == WorkflowTemplate::ATTACHED_TO_FACILITY){
                return $this->facilityTriggers($companyCode, $templateCode);
            }else {
                return $this->databaseTriggers($templateCode);
            }
        }
    }
    public function facilityTriggers($companyCode, $templateCode) {
        return "trigger:FacilityTrigger --companyCode={$companyCode} --templateCode={$templateCode}";
    }
    public function databaseTriggers($templateCode) {
        return "trigger:BucketDatabaseValues --param={$templateCode}";
    }
    public function dailySchedule() {
        return "trigger:BucketDatabaseValues --param=";
    }
    public function convertTo24HourFormat($time12HourFormat) {
        try {
            $time = Carbon::createFromFormat('h:i A', $time12HourFormat);
            return $time->format('H:i');
        } catch (\Exception $e) {
            return false;
        }
    }
    public function getMonthNumber($monthName) {
        try {
            $date = Carbon::createFromFormat('F', $monthName);
            return $date->month;
        } catch (\Exception $e) {
            return 0;
        }
    }
    public function getDayNumber($dayName) {
        try {
            $date = Carbon::parse('next ' . $dayName);
            return $date->dayOfWeek;
        } catch (\Exception $e) {
            return 0;
        }
    }
    /**
    * @param $days
    * Validate if given param is array of days.
    * Or first or last day of the month
    */
    public function validateDays($day) {
        if (is_array($day)) {
            return $day;
        }else {
            switch ($day) {
            case 'first':
                return [Carbon::now()->startOfMonth()->day];
            break;
            case 'last':
                return [Carbon::now()->endOfMonth()->day];
            case 'first_business':
                $firstBusinessDay = Carbon::now()->firstOfMonth();
                while ($firstBusinessDay->isWeekend()) {
                    $firstBusinessDay->addDay();
                }
                return [$firstBusinessDay->day];
            break;
            case 'last_business':
                $lastBusinessDay = Carbon::now()->lastOfMonth();
                while ($lastBusinessDay->isWeekend()) {
                    $lastBusinessDay->subDay();
                }
                return [$lastBusinessDay->day];
            break;
            default:
                return null;
            }
        }
    }
    /**
      * @param userId
      * @param companyId
      * @param filename
      * @return boolean
    */
    public function workflowFileExists($userId, $companyId, $filename) {
        $file = TestWorkflowFiles::where('user_id', $userId)
        ->where('company_id', $companyId)
        ->where('file_name', 'LIKE', '%' . $filename . '%')
        ->first();
        return $file ? true : false;
    }
    /**
     * @param Request | File object | ReportId
    */
    public function validateWorkflowFile($request) {
        $data = $this->readWorkflowFile($request->file('file'));
        if(count($data)) {
            $header = $data[0];
            return $this->fileStructureValidate($header, $request->reportId);
        }
    }
    /**
     * @param File
    */
    public function readWorkflowFile($file) {
        $data =  Excel::toArray(null, $file);
        return $data ? $data[0] : [];
    }

    /**
     * @param CSV rows headers
     * @return boolean
    */
    public function fileStructureValidate($headers, $reportId) {
        $report = Report::where('id', $reportId)->first();
        if($report) {
            $headers = array_map(function($value){return trim($value);}, $headers);
            $headersForValidation = array_slice($headers, 0, count($report->columns[0]));
            foreach ($report->columns as $columns) {
                $validationResults[] = serialize($headersForValidation) == serialize($columns);
            }
            if(!in_array(true, $validationResults)){
                return false;
            } else {
                return true;
            }

        }
        return false;
    }
    /**
     * Test and fetch workflow builder rules based on the provided ReportId, and Rules.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function executeWorkflowTest($request) {
        $output = [];
        $template = WorkflowTemplate::find($request->template_id);
        if(!$template) {
            return response()->json(['error' => 'Template not found'], 404);
        }
        $settings = $template->WorkflowSettings;
        $settings->rules = json_encode($request->rules);
        $rules = $this->convertRules($settings);
        $template->business_rules  = $rules;
        if($request->report_id == 0) {
            if($template->attached_to ==WorkflowTemplate::ATTACHED_TO_FACILITY) {
                $output = $this->processFacilityTriggers($template);
                return $output;
            }
            $output = $this->processDatabaseTriggers($template);
        }else {
            $output = $this->processReportFile($request->report_id, $template);
        }
        return $output;
    }
    /**
     * Process the report file and return the output
     * @param int $reportId
     * @param WorkflowTemplate $template
     * @return array
     */
    private function processReportFile($reportId, $template)
    {
        $output = [];
        $testFile = TestWorkflowFiles::find($reportId);
        if (!$testFile) {
            return response()->json(['error' => 'Report file not found'], Response::HTTP_NOT_FOUND);
        }
        try {
            // Fetch file from S3 and write to local storage
            $url = Storage::disk('s3')->get($testFile->url);
            $localPath = storage_path('app/temp.csv');
            file_put_contents($localPath, $url);
            $rows = $this->readWorkflowFile($localPath);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to process report file'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        $output[] = count($rows) > 0 ? ['header' => $rows[0]] : ['header' => []];
        $workflowService = resolve('App\ARP\Workflow\Services\WorkflowService');
        foreach (collect($rows)->slice(1) as $row) {
            $output[] = $workflowService->testTrigger($row, $rows[0], $template);
        }
        unlink($localPath);
        return $output;
    }
    /**
     * Trigger Database Workflows.
     * @param $workflowTemplate
     * @return Matched Rows
     */
    public function processDatabaseTriggers($workflow) {
        $output = [];
        $header = ['Payer Name', 'Payer Type', 'Bucket Name', 'Balance', 'Color Label',  'Notes Counts', 'Color Duration', 'Notes Duration', 'Company'];
        $this->dbRows[0] = ['header' => $header];
        $workflowBucketService = APP('App\ARP\Workflow\Services\WorkflowBucketService');
        $data = $workflowBucketService->processDatabaseWorkflows($workflow, false);
        foreach($data as $value) {
            $this->getRowValues($value, $header);
        }
        return $this->dbRows;
    }
    /**
     * Trigger Facility Workflows.
     * @param $workflowTemplate
     * @return Matched Rows
     */
    public function processFacilityTriggers($workflow) {
        $output = [];
        $columns = ['name', 'code', 'state', 'zip', 'phone',  'address'];
        $header = ['Facility Name', 'Facility Code', 'State', 'Zip', 'Phone',  'Address'];
        $this->dbRows[0] = ['header' => $header];
        $data = Facility::select($columns)->where('enabled', 1)->where('company_id', $workflow->company_id)->get();
        $this->getRowValues($data, $header);
        return $this->dbRows;
    }
    /**
     * Map human-readable column names to database columns.
     * @param string $name
     * @return string|null
     */
    public function mapDatabaseColumns($name) {
        $columns = [
            'Company' => 'company_id',
            'Bucket Name' => 'bucket_name',
            'Color Label' => 'label',
            'Payer Type' => 'payer_type_name',
            'Notes Counts' => 'notes_counts',
            'Color Duration' => 'color_duration',
            'Notes Duration' => 'notes_duration',
            'Payer Name' => 'payer_name',
            'Balance' => 'bucket_amount',
            'Facility Name' => 'name',
            'Facility Code' => 'code',
            'State' => 'state',
            'Zip' => 'zip',
            'Phone' => 'phone',
            'Address' => 'address'
        ];
        return $columns[$name];
    }
    /**
     * Get row values mapped to the correct columns based on the header.
     * @param \Illuminate\Support\Collection|array $data
     * @param array $header
     * @return array
     */
    public function getRowValues($data, $header) {
        foreach($data as $value) {
            $rows = [];
            foreach($header as $index => $head) {
                $column = $this->mapDatabaseColumns($head);
                $rows[] = $value->{$column} ?? null;
            }
            $this->dbRows[] = ['rows'=>$rows, 'rules'=>$this->rulesMatch, 'matched' => true];
        }
    }
}
