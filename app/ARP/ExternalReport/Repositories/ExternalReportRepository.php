<?php

namespace app\ARP\ExternalReport\Repositories;

interface ExternalReportRepository
{
    public function getExternalReports();
    public function createUpdateGlCode($codes);
}
