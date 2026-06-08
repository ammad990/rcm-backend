<?php

namespace App\ARP\Import\Services;

use App\Models\Import;

use App\ARP\Import\Repositories\ImportRepository;

use Auth;

class ImportService
{
    /**
     * @var ImportRepository
     */
    private $importRepository;
    private $path = 'reports';

    /**
     * ImportUserService constructor.
     *
     * @param ImportRepository $importRepository
     */
    public function __construct(ImportRepository $importRepository)
    {
        $this->importRepository = $importRepository;
    }

    /**
     * @return mixed
     */
    public function getLastImportARAgingReport($companyId = null)
    {
        $companyId = $companyId ? $companyId : Auth::user()->company->id;
        return $this->importRepository->getLastImport($companyId, Import::EVENT_UPDATE_BALANCES);
    }

    public function getLastColorShiftARAgingReport($companyId = null)
    {
        $companyId = $companyId ? $companyId : Auth::user()->company->id;
        return $this->importRepository->getLastColorShift($companyId, Import::EVENT_UPDATE_BALANCES);
    }
}
