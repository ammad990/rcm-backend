<?php

namespace App\ARP\Task\Repositories;

use App\Models\TaskOwnerRule;

use App\ARP\DbRepository;

use App\Traits\TableFilters;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Auth;


class DbTaskOwnerRuleRepository extends DbRepository implements TaskOwnerRuleRepository
{
    use TableFilters;

    /** @var  TaskOwnerRule $model */
    protected $model;

    public function __construct(TaskOwnerRule $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection|mixed|void
     */
   public function fetchAll($filters = [])
   {
       $query = DB::table('task_owner_rules')
           ->select('task_owner_rules.id as task_owner_rule_id',
               'task_owner_rules.name as task_owner_rule_name',
               'task_owner_rules.current_rule as task_owner_rule_current_rule',
               'task_owner_rules.awaiting_implementation as task_owner_rule_awaiting_implementation',
               'task_owner_rules.code as task_owner_rule_code',
               'task_owner_rules.required as task_owner_rule_required',
               'task_owner_rules.editor_id as task_owner_rule_editor_id',
               'task_owner_rules.report_id as task_owner_rule_report_id',
               'task_owner_rules.editor_id as task_owner_rules_editor_id',
               'task_owner_rules.owner_id as task_owner_rule_owner_id',
               'task_owner_rules.owner_type as task_owner_rule_owner_type',
               'reports.name as report_name',
               'reports.site as report_site'
           )
           ->leftJoin('reports', 'reports.id', '=', 'task_owner_rules.report_id');
       $this->filterByCompany($query, false, 'task_owner_rules');
       $this->searchByField($query, $filters, 'search', 'task_owner_rules', 'name');
       $this->searchByFullString($query, $filters, 'attached_to', 'reports', 'attached_to');
       $this->filterByField($query, $filters, 'report_id', '', 'report_id');
       !Arr::has($filters, 'active') ? : $query->whereNotNull('current_rule');
       return $query->get();
   }
}
