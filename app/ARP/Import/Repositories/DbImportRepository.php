<?php namespace App\ARP\Import\Repositories;

use App\Models\Import;

use App\ARP\DbRepository;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DbImportRepository extends DbRepository implements ImportRepository
{
    /** @var  Import $model */
    protected $model;

    /**
     * DbImportRepository constructor.
     * @param Import $model
     */
    public function __construct(Import $model)
    {
        parent::__construct($model);
    }

    /**
     * @param $companyId
     * @param null $event
     * @return mixed|void
     */
    public function getLastImport($companyId, $event = null)
    {
        $query = $this->model
            ->select('imports.*')
            ->join('reports', 'reports.report_name', 'imports.name')
            ->join('company_report', 'reports.id', 'company_report.report_id')
            ->where([
                'imports.state' => Import::STATE_FINISH_IMPORT,
                'imports.company_id' => $companyId,
                'company_report.watch_date' => true,
            ])
            ->where('event', 'like', "%$event%");
        return $query->latest()->first();
    }

    /**
     * @param null $reportCode
     * @return mixed
     */
    public function getLastImportByCompanies($reportCode = null)
    {
        $query = $this->model
            ->select('imports.company_id', DB::raw('MAX(imports.id) as id'))
            ->join('reports', 'reports.report_name', 'imports.name');
        !$reportCode ? : $query->where('reports.code',$reportCode);
        $query->groupBy('company_id');
            return $query->get();
    }

    /**
     * @param $companyId
     * @param $event
     * @return Import|mixed
     */
    public function getLastColorShift($companyId, $event = null)
    {
        $last_color_shift = $this->model->where([
            'state' => Import::STATE_FINISH_IMPORT,
            'color_shift' => 1,
            'company_id' => $companyId
        ])->where('event', 'like', "%$event%")->latest()->first();

        if ($last_color_shift && Carbon::parse($last_color_shift->exported_at)->isLastOfMonth()) {
            $last_color_shift->exported_at = Carbon::parse($last_color_shift->exported_at)->addDay();
        }
        return $last_color_shift;
    }
}
