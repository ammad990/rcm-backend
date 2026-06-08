<?php

namespace App\Imports\Dev;

use App\Models\Resident;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ResidentsListImport implements ToCollection
{
    private $residentRepository;
    private $facilityRepository;
    private $companyRepository;

    /**
     * ARAgingReportImport constructor.
     * @param $companyId
     */
    public function __construct($companyId)
    {

        $this->residentRepository = app('App\ARP\Resident\Repositories\ResidentRepository');
        $this->facilityRepository = app('App\ARP\Facility\Repositories\FacilityRepository');
        $this->companyRepository = app('App\ARP\Company\Repositories\CompanyRepository');

        $this->getCompany($companyId);
    }

    /**
     * @param \Throwable $e
     */
    public function onError(\Throwable $e) {}

    /**
     * @return array
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * @param Collection $rows
     * @throws Exception
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            if($index > 0){
                $facility = $this->getFacility($row);

                $resident = Resident::firstWhere([
                    'facility_code_resident_id' => trim($row[1]).'_'.trim($row[12]),
                    'company_id' => $this->company->id
                ]);
                $resident ? : $this->residentStore($row, $facility);
            }
        }

    }


    /**
     * @param $companyId
     */
    private function getCompany($companyId)
    {
        $this->company = $this->companyRepository->getBy('id', $companyId);
    }

    /**
     * @param $row
     * @param $facility
     */
    public function residentStore($row, $facility)
    {
        $residentData = [
            'resident_id' => trim($row[12]),
            'facility_id' => $facility->id,
            'company_id' => $this->company->id,
            'facility_code_resident_id' => trim($row[1]).'_'.trim($row[12]),
            'last_name' => strtoupper(trim($row[6])),
            'first_name' => strtoupper(trim($row[4])),
            'middle_name' => strtoupper(trim($row[5])),
            'birth_date' => $this->formatData($row[7]),
            'discharged_date' => $this->formatData($row[11]),
        ];
        $resident = $this->residentRepository->createNew($residentData);
        $this->residentRepository->save($resident);
    }

    /**
     * @param $row
     * @return mixed
     */
    public function getFacility($row)
    {
        return  $this->facilityRepository->updateOrCreate(
            [ 'code' => trim($row[1]), 'company_id' => $this->company->id],
            ['name' => trim($row[14])]
        );
    }

    /**
     * @param $date
     * @return null|string
     */
    public function formatData($date)
    {
        if($date != 'NULL'){
            return Carbon::createFromFormat('Y-m-d', substr($date, 0, 10))->toDateTimeString();
        }
        return Null;
    }
}
