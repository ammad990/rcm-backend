<?php namespace App\ARP\Workflow\Repositories;

use App\Models\WorkflowSettings;
use App\ARP\DbRepository;
use App\Traits\TableFilters;
use DB;
use Auth;


class DbWorkflowBuilderRepository extends DbRepository implements WorkflowBuilderRepository
{
    use TableFilters;

    /** @var  WorkflowSettings $model */
    protected $model;
    /**
     * Constructor method
     *
     * @param WorkflowSettings $model
     */
    public function __construct(WorkflowSettings $model)
    {
        parent::__construct($model);
    }
}
