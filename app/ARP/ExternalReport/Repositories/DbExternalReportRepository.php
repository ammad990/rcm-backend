<?php

namespace app\ARP\ExternalReport\Repositories;

use App\ARP\ExternalReport\Repositories\ExternalReportRepository;
use Auth;

use App\ARP\DbRepository;
use App\Models\ExternalReport;

class DbExternalReportRepository extends DbRepository implements ExternalReportRepository
{
    protected $model;

    public function __construct(ExternalReport $model)
    {
        parent::__construct($model);
    }

    public function getExternalReports()
    {
        return $this->model
               ->where(function ($query) {
                   $query->where('only_admins', 0);
                   $query->orWhere('only_admins', Auth::user()->isAdmin());
               })
               ->where(function ($query) {
                   $query->whereNull('user_id');
                   $query->orWhere('user_id', Auth::user()->id);
               })
               ->where(function ($query) {
                   $query->whereNull('company_id');
                   $query->orWhere('company_id', Auth::user()->company_id);
               })->orderByDesc('company_id')->take(1)->get();
    }

    public function createUpdateGlCode($codes)
    {
        $this->model->firstWhere('company_id', Auth::user()->company_id)?->update([
            'gl_codes' => $codes
        ]);
    }
}
