<?php

namespace App\Imports\Dev;

use App\Models\Facility;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;


class FacilitiesListImport implements ToCollection
{
    private $companyRepository;

    /**
     * ARAgingReportImport constructor.
     * @param $companyId
     */
    public function __construct($companyId)
    {
        $this->companyRepository = app('App\ARP\Company\Repositories\CompanyRepository');

        $this->getCompany($companyId);
    }

    /**
     * @param Collection $rows
     * @throws Exception
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            if($row[3] == 'Y') {
                $this->getFacility($row);
            }
        }
    }

    /**
     * @param $row
     * @return mixed
     */
    private function getFacility($row)
    {
        return  Facility::firstOrCreate(
            [ 'code' => trim($row[0]), 'company_id' => $this->company->id],
            ['name' => trim($row[1])]
        );
    }

    /**
     * @param $companyId
     */
    private function getCompany($companyId)
    {
        $this->company = $this->companyRepository->getBy('id', $companyId);
    }
}
