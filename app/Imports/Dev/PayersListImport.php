<?php

namespace App\Imports\Dev;

use App\Models\Payer;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class PayersListImport implements ToCollection
{
    private $companyRepository;
    private $payerRepository;
    private $payerTypeRepository;

    /**
     * ARAgingReportImport constructor.
     * @param $companyId
     */
    public function __construct($companyId)
    {
        $this->companyRepository = app('App\ARP\Company\Repositories\CompanyRepository');
        $this->payerRepository = app('App\ARP\Payer\Repositories\PayerRepository');
        $this->payerTypeRepository = app('App\ARP\Payer\Repositories\PayerTypeRepository');

        $this->getCompany($companyId);
    }

    /**
     * @param Collection $rows
     * @throws Exception
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            if($index > 0){
                $payerType = $this->getPayerType($row);
                $this->getOrCreatePayer($row, $payerType);
            }
        }
    }



    /**
     * @param $row
     * @param $payerType
     * @return mixed
     */
    private function getOrCreatePayer($row, $payerType)
    {
        return Payer::firstOrCreate(
            [
                'company_id' => $this->company->id,
                'code' => trim($row[1]),
                'code2' => trim($row[2]),
                'desc' => trim($row[3]),
                'type_id' => $payerType->id,
                'account' => trim($row[5]),
            ],
            []
        );
    }

    /**
     * @param $row
     * @return mixed
     */
    private function getPayerType($row)
    {
        return $this->payerTypeRepository->updateOrCreate(
            ['name' => trim($row[4]), 'company_id' => $this->company->id],
            []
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
