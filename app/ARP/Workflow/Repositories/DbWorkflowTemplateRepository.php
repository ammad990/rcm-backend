<?php namespace App\ARP\Workflow\Repositories;

use App\Models\WorkflowTemplate;

use App\ARP\DbRepository;

use App\Traits\TableFilters;

use Auth;
use Illuminate\Support\Arr;

class DbWorkflowTemplateRepository extends DbRepository implements WorkflowTemplateRepository
{
    use TableFilters;

    /** @var WorkflowTemplate $model */
    protected $model;

    public function __construct(WorkflowTemplate $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection|mixed
     */
    public function fetchAll($filters = [], $includeEagerLoading = false)
    {
        $query = $this->model
            ->with(['workflowSettings', 'workflowclones', 'taskTemplates.allTasks'])
            ->withCount('workflowclones')
            ->select('workflow_templates.*',
                'reports.name as report_name',
                'reports.site as report_site')
            ->leftJoin('reports', 'reports.id', '=', 'workflow_templates.report_id');
            // Disabling workflow builder related templates
            $query->where('workflow_templates.workflow_selection_type' , '<', 2);
            $query->whereNull('workflow_templates.deleted_at');

        $this->filterByCompany($query, false, 'workflow_templates');
        $this->filterByField($query, $filters, 'creator_id', '', 'creator_id');
        $this->filterByField($query, $filters, 'report_id', '', 'report_id');
        $this->filterByField($query, $filters, 'attached_to', '', 'attached_to');
        if(isset($filters['id_'])) {
            $this->filterById($query, 'workflow_templates.id', $filters);
        }
        if(Arr::has($filters, 'workflow_id')) {
           $this->filterByField($query, $filters, 'workflow_id', '', 'workflow_templates.id');
        }else{
            $this->searchByField($query, $filters, 'search', 'workflow_templates', 'name');
        }

        //This check is here so if any other piece of code is calling the same
        //function it will not break
        if($includeEagerLoading){
            $this->includeEagerLoading($query);
        }

        $query->orderBy('id', 'desc');
        return $query->get();
    }

    private function includeEagerLoading($query){
        $query->with(['taskTemplates' => function($q){
            //this relation call is used here so in TaskTemplates Json Resource
            //we dont need to query in toArray method
            $q->with('ownerRule');

            //this relation call is used to get the count of all tasks
            //so in WorkflowTemplates json resource we dont need to query in toArray method
            $q->withCount(['allTasks' => function($w){
                $w->whereIn('status', [1,2]);
            }]);
            $q->orderBy('order');
        }]);

        //this count relation call is used to get the count of all workflows with deleted
        //record as well so in WorkflowTemplates json resource we dont need to query in toArray method
        $query->withCount([
            'workflows as workflows_count' => function ($q) {
                $q->withTrashed();
        }]);
        return $query;
    }

    /**
     * @param $companyId
     * @param bool $attachedTo
     * @return mixed
     */
    public function getNames($companyId, $attachedTo = null)
    {
        $query = $this->model->select('id', 'name', 'attached_to')->where('company_id', $companyId);
        $this->excludeWorkflow($query,'name');
        !$attachedTo ? : $query->where('attached_to', ucfirst($attachedTo));
        $query->orderBy('name', 'asc');
        $query->orderBy('attached_to', 'asc');
        return $query->get();
    }
    /**
     * @param $companyId
     * @param bool $attachedTo
     * @return Array
     */
    public function lookUpWorkflowNames($companyId, $type){
        $names = $this->getNames($companyId, $type);
        $workflow_names = [];
        foreach($names as $name){
            $workflow_names[] = $name->name;
        }
        return $workflow_names;
    }
    /**
     * @param $companyId
     * @param $reportId
     * @param int $state
     * @param null $attachedTo
     * @return mixed
     */
    public function getByTypeOfCreation($companyId, $reportId, $state = WorkflowTemplate::STATE_ACTIVE, $attachedTo = null)
    {
        $query = WorkflowTemplate::where([
            'report_id' => $reportId,
            'state' => $state,
            'company_id' => $companyId]);
        !$attachedTo ? : $query->where('attached_to', $attachedTo);
        $query->orderBy('order', 'asc');
        return $query->get();
    }

    /**
     * @param $companyId
     * @return array
     */
    public function getCreatorsIdForCompany($companyId)
    {
        $themplates = $this->model->where(['company_id' => $companyId])->get();
        return array_unique($themplates->pluck('creator_id')->toArray());
    }

    /**
     * @param $companyId
     * @return mixed
     */
    public function getTemplateWaitingForPayment($companyId)
    {
        return $this->model->firstWhere(['company_id' => $companyId, 'code' => WorkflowTemplate::REQUIRED_WORKFLOW_TEMPLATE_WAITING_FOR_PAYMENT]);
    }

    /**
     * @param $companyId
     * @return mixed
     */
    public function getTemplateNeedsWorkflow($companyId)
    {
        return $this->model->firstWhere(['company_id' => $companyId, 'code' => WorkflowTemplate::REQUIRED_WORKFLOW_TEMPLATE_NEEDS_WORKFLOW_CODE]);
    }
    public function filterById($query, $column, $filters) {
        $id = $filters['id_'][0];
        $query->where($column , $id);
        return $query;
    }
}
