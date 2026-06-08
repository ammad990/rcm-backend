<?php
namespace App\ARP\Report\Services;

use App\Models\Report;
use App\Models\WorkflowReports;

use App\ARP\Report\Repositories\ReportRepository;

use App\Traits\TableFilters;

use Auth;

class ReportService
{
    use TableFilters;
    /**
     * @var ReportRepository
     */
    protected $reportRepository;

    /**
     * ReportService constructor.
     * @param ReportRepository $reportRepository
     */
    public function __construct(ReportRepository $reportRepository)
    {
        $this->reportRepository = $reportRepository;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getReports($filters = [])
    {
        $filters = $this->prepareFilters($filters);
        return $this->reportRepository->fetchAll($filters);
    }
    /**
     * @param array $filters
     * @return mixed
     */
    public function getWorkflowReports()
    {
        return WorkflowReports::select('id', 'code', 'columns', 'report_type')->get();
    }
}
