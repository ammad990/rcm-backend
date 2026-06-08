<?php

namespace app\ARP\ExternalReport\Services;

use App\ARP\ExternalReport\Repositories\ExternalReportRepository;

class ExternalReportService
{
    private $externalReportRepository;

    public function __construct(ExternalReportRepository $externalReportRepository)
    {
        $this->externalReportRepository = $externalReportRepository;
    }

    public function getExternalReports()
    {
        return $this->externalReportRepository->getExternalReports();
    }

    public function createUpdateGlCode($codes) 
    {
        return $this->externalReportRepository->createUpdateGlCode($codes);
    }
}
