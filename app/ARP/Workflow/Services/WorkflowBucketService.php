<?php

namespace App\ARP\Workflow\Services;

use App\Models\Resident;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkflowBucket;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowDevelopmentRule;
use App\Models\Task;
use App\Models\TaskTemplate;
use App\Models\Balance;
use App\Models\Facility;
use App\Models\BucketDetail;
use App\ARP\Workflow\Repositories\WorkflowBucketRepository;

use App\Traits\TableFilters;
use App\Traits\DateTrait;
use App\ARP\Workflow\Services\WorkflowService;
use Carbon\Carbon;
use Cache;
use Auth;
use Illuminate\Support\Arr;
use DB;


class WorkflowBucketService
{
    use TableFilters, DateTrait;

    const RULE_AND = 'AND';
    const RULE_OR = 'OR';
    const RULE_OR_HAVING = 'ORHAVING';
    const RULE_HAVING = 'HAVING';
    const RULE_DAYS = 'DAYS';

    /**
     * @var WorkflowTemplateRepository
     */
    protected $workflowBucketRepository;
    /**
     * @var WorkflowService
     */
    protected $workflowService;
    /**
     * @var query Object
     */
    protected $workflowQuery;
    /**
     * @var businessRulesState
     */
    protected $businessRulesState;
    public $anyBucket = null;
    public $orHaving;
    private $templateCode;

    /**
     * WorkflowTemplateService constructor.
     * @param WorkflowTemplateRepository $workflowTemplateRepository
     * @param WorkflowService $workflowService
     * @param TaskService $taskService
     * @param ChangeLogService $changeLogService
     */
    public function __construct(
        WorkflowBucketRepository $workflowBucketRepository,
        workflowService $workflowService
    ) {
        $this->workflowBucketRepository = $workflowBucketRepository;
        $this->workflowService = $workflowService;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getWorkflowsByBucket($filters = [])
    {
        $workflows = $this->workflowBucketRepository->fetchAllForBucket($filters);
        $currentUser = auth()->user();
        $records = $workflows->map(function ($flow) use ($currentUser) {
            $tasks = $this->workflowService->getTasks($flow->id);
            $canModify = $this->workflowService->userCanDeleteWorkflow($flow->user_id);

            return [
                'id' => $flow->id,
                'name' => $flow->name,
                'description' => $flow->description,
                'balance_id' => $flow->balance_id,
                'bucket_id' => $flow->bucket_id,
                'tasks' => $tasks,
                'user_id' => $flow->user_id,
                'can_modify' => $canModify,
            ];
        })->toArray();
        return $records;

    }

    /**
     * @param companyId
     * @return mixed
     */
    public function getBucketDatabaseTrigger($companyId, $bucketName, $bucketNameCurrent, $templateCode)
    {
        $this->templateCode = $templateCode;
        $this->workflowQuery = $this->workflowBucketRepository->fetchBucketDatabaseTrigger($companyId, $bucketName, $bucketNameCurrent);
        $this->applyCustomRules($bucketNameCurrent);
    }

    /**
     * @param $ruleType
     * @param $type
     * @param $query
     * @param $column
     * @param $operator
     * @param $values
     * @return mixed
     */
    public function prepareConditions($ruleType, $type, $query, $column, $operator, $values)
    {
        switch ($ruleType) {

            case self::RULE_AND:
                return $this->applyConditions($type, $query, $column, $operator, $values);
                break;
            case self::RULE_OR:
                return $query->orWhere(function ($subquery) use ($type, $column, $operator, $values) {
                    $this->applyConditions($type, $subquery, $column, $operator, $values);
                });
                break;
        }
    }

    /**
     * @param $type
     * @param $query
     * @param $column
     * @param $operator
     * @param $values
     * @return mixed
     */
    public function applyConditions($type, $query, $column, $operator, $values)
    {
        switch ($type) {
            case self::RULE_AND:
                if ($values === '!NULL' && $operator === '=') {
                    $query->whereNotNull($column);
                } else {
                    $query->where($column, $operator, $values);
                }
                return $query;
                break;
            case self::RULE_OR:
                //Handle cases where we need to query Null conditions
                if (count($values) === 1 && $values[0] === 'NULL' && $operator === '=') {
                    $query->whereNull($column);
                } elseif ($operator === '!LIKE') {
                    $query->whereNotIn($column, $values);
                } elseif ($operator === '! LIKE') {
                    $query->whereNotIn($column, $values);
                } elseif ($operator === '!!LIKE') {
                    foreach ($values as $value) {
                        $query->where($column, 'NOT LIKE', '%' . $value . '%');
                    }
                } elseif ($operator === 'LIKE!!') {
                    foreach ($values as $value) {
                        $query->where($column, 'LIKE', '%' . $value . '%');
                    }
                } else {
                    $query->whereIn($column, $values);
                }
                return $query;
                break;
            case self::RULE_HAVING:
                if ($column === "notes_counts") {
                    $query->havingRaw($column . " " . $operator . " " . $values);
                } elseif($column === "amount_difference"){
                    $query->havingRaw($column." ".$operator." ".$values);
                } else {
                    $query->havingRaw("DATEDIFF(NOW(), $column) $operator ?", [$values]);
                }
                return $query;
                break;
            case self::RULE_DAYS:
                $query->whereRaw("DATEDIFF(NOW(), $column) $operator ?", [$values]);
                return $query;
                break;
            default:
        }
    }

    /**
     * @param $rules
     */
    public function checkBusinessRules($rules)
    {

        if (!count($rules)) {
            $this->businessRulesState = true;
        } elseif (
            (Arr::has($rules, 'rule') && !Arr::has($rules, 'conditions')) ||
            (Arr::has($rules, 'conditions') &&
                count(array_filter($rules['conditions'], function ($item) {
                    return $item;
                })) == count($rules['conditions']))
        ) {
            $this->businessRulesState = $this->checkSimpleRules($rules);
        } else {
            $rules = array_map(array(&$this, 'checkSimpleRules'), $rules);
            $this->checkBusinessRules($rules);
        }
    }

    public function checkSimpleRules($rules)
    {
        if (is_array($rules)) {
            if (Arr::has($rules, 'column') || Arr::has($rules, 'columns')) {
                return $this->checkRule($rules);
            } else {
                return array_map(array(&$this, 'checkSimpleRules'), $rules);
            }
        }
        return $rules;
    }

    public function checkRule($rule)
    {
        if ($rule['table'] != '') {
            $column = $rule['table'] . "." . $rule['column'];
        } else {
            $column = $rule['column'];
        }
        $values = $rule['values'];
        $operator = $rule['equal'];
        $rule = $rule['rule'];
        if ($column === "balances.Any") {
            $bucketAlias = $this->getDefaultBucket();
            $column = "balances." . $bucketAlias;
        }
        //Need to handle some exception like if we need to get all Buckets
        if ($column === "bucket_details.bucket_name_current" && $values[0] === "All") {
            $values = $this->getBucketNames();
        }
        $output = ['type' => $rule, 'column' => $column, "equal" => $operator, "values" => $values];
        return $output;
    }

    public function getBusinessRuleResults()
    {
        unset($this->businessRulesState['conditions'][0]);
        return $this->businessRulesState;
    }

    /**
     * @return mixed
     */
    public function applyBusinessRules()
    {
        foreach ($this->businessRulesState['conditions'] as $conditions) {
            if (!isset($conditions['rule'])) {
                $column = $conditions['column'];
                $equal = $conditions['equal'];
                $values = $conditions['values'];
                $type = $conditions['type'];
                $this->workflowQuery = $this->prepareConditions($ruleType = self::RULE_AND, $type, $this->workflowQuery, $column, $equal, $values);
            } else if ($conditions['rule'] === self::RULE_OR) {
                $orConditions = $conditions['conditions'];
                $this->workflowQuery->where(function ($subQuery) use ($orConditions) {
                    foreach ($orConditions as $index => $condition) {
                        $column = $condition['column'];
                        $equal = $condition['equal'];
                        $values = $condition['values'];
                        $type = $condition['type'];
                        if ($index === 0) {
                            $subQuery = $this->prepareConditions($ruleType = self::RULE_AND, $type, $subQuery, $column, $equal, $values);

                        } else {
                            $subQuery = $this->prepareConditions($ruleType = self::RULE_OR, $type, $subQuery, $column, $equal, $values);
                        }
                    }
                });
            } else if ($conditions['rule'] === self::RULE_OR_HAVING) {
                $having = $conditions['conditions'];
                $prefix = 'OR ';
                $this->orHaving = null;
                foreach ($having as $index => $condition) {
                    $column = $condition['column'];
                    $equal = $condition['equal'];
                    $values = $condition['values'];
                    $type = $condition['type'];
                    if ($column === "notes_counts") {
                        $this->orHaving .=DB::raw($column." ".$equal." ".$values)." ".$prefix;
                    }elseif($column === "amount_difference"){
                        $this->orHaving .= DB::raw($column . " " . $equal . " " . $values) . " " . $prefix;
                    } else {
                        $this->orHaving .= DB::raw("DATEDIFF(NOW(), $column) $equal" . " " . $values) . " " . $prefix;
                    }
                }
                $this->orHaving = rtrim($this->orHaving, 'OR ');
                $this->workflowQuery = $this->workflowQuery->havingRaw($this->orHaving);
            }
        }
        return $this->workflowQuery;
    }

    /**
     * @param queryResults
     * @param workflowTemplate
     * @return mixed
     */
    public function triggerBucketWorkflow($data, $workflow)
    {
        foreach ($data as $result) {
            if ($result) {
                $balance = Balance::where('id', $result->balance_id)->first();
                $resident = Resident::where('id', $result->resident_id)->first();
                $facility_id = $resident['facility_id'];
                $facility = Facility::where('id', $facility_id)->first();
                try {
                    DB::transaction(function () use ($resident, $workflow, $result, $balance, $facility) {
                        $this->workflowService->createWorkflowOnJobs($facility, $workflow, $resident, $balance, $result);
                    });
                } catch (Exception $exception) {
                    Log::alert("Error in DB based bucket triggers: " . $exception->getMessage());
                }
            }
        }
    }

    /**
     * @return Bucket Names
     */
    public function getBucketNames()
    {
        $results = [];
        $names = BucketDetail::select('bucket_name_current')->distinct()->get();
        foreach ($names as $name) {
            $results [] = $name->bucket_name_current;
        }
        return $results;
    }

    /**
     * @return Bucket Names Current from Business Rules
     */
    public function getBucketNameCurrent($rules)
    {
        $name = [];
        foreach ($rules as $rule) {

            if (isset($rule['column']) && $rule['column'] === 'bucket_name_current') {
                $name = $rule['values'];
                continue;
            }
        }
        return $name;
    }

    /**
     * @return Bucket Names
     */
    public function getBucketBalance($id)
    {
        return WorkflowBucket::select('bucket_balance')->where('id', $id)->first();
    }

    public function setDefaultBucket($bucket)
    {
        $this->anyBucket = $bucket;
    }

    public function getDefaultBucket()
    {
        return $this->anyBucket;
    }

    public function processDatabaseWorkflows($workflow, $trigger = true)
    {
        $output = [];
        $bucketName = $workflow->business_rules['conditions'][0]['values'];
        $bucketNameCurrent = $this->getBucketNameCurrent($workflow->business_rules['conditions']);
        $bucketNameOverlap = false;
        if (count($bucketNameCurrent) === 0) {
            $bucketNameCurrent = $bucketName;
            $bucketNameOverlap = true;
        }
        foreach ($bucketName as $name) {
            if ($bucketNameOverlap) {
                unset($bucketNameCurrent);
                $bucketNameCurrent[] = $name;
            }
            $this->setDefaultBucket($name);
            $this->getBucketDatabaseTrigger($workflow->company_id, $name, $bucketNameCurrent, $workflow->code);
            $this->checkBusinessRules($workflow->business_rules);
            $this->getBusinessRuleResults();
            $query = $this->applyBusinessRules();
            if ($trigger) {
                $this->triggerBucketWorkflow($query->get(), $workflow);
            } else {
                $output[] = $query->get()->take(5);
            }
        }
        return $output;
    }

    public function getBucketId($balanceId, $bucketName)
    {
        $bucketId = null;
        $bucket = WorkflowBucket::where('balance_id', $balanceId)->where('bucket_name_current', $bucketName)->first();
        if ($bucket) {
            $bucketId = $bucket->id;
        }
        return $bucketId;
    }

    /**
     * @params Bucket Name
     * This is used to apply some custom check
     * AW-3544 for this requirements
     */
    public function applyCustomRules($bucketName)
    {
        switch ($this->templateCode) {
            case '804':
                $this->workflowQuery = $this->workflowBucketRepository->matchWithWorkflowName($this->workflowQuery, $bucketName);
                break;
        }
    }
}
