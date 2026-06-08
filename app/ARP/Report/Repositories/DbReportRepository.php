<?php namespace App\ARP\Report\Repositories;

use App\Models\Report;

use App\ARP\DbRepository;

use App\Traits\TableFilters;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;


class DbReportRepository extends DbRepository implements ReportRepository
{
    use TableFilters;

    /** @var  Report $model */
    protected $model;

    /**
     * DbReportRepository constructor.
     * @param Report $model
     */
    public function __construct(Report $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection|mixed
     */
    public function fetchAll($filters = [])
    {
//        $query = DB::table('reports')
//            ->select('*');
//            ->rightJoin('company_report', 'reports.id', 'company_report.report_id');
        $query = auth()->user()->company->reports();
        !Arr::has($filters, 'attached_to') ? : $query = $query->where('attached_to', 'LIKE', '%'.$filters['attached_to'].'%');
//        $query = $this->filterByCompany($query, false, 'company_report');

        return $query->get();
    }
}
