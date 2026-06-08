<?php
namespace App\Imports\Dev;

use App\Models\Facility;
use App\Models\Resident;
use App\Models\Balance;
use App\Models\NoteEMR;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class NotesListImport implements ToCollection
{
    private $residentRepository;
    private $companyRepository;
    private $payerRepository;
    private $payerTypeRepository;
    private $index;
    /**
     * ARAgingReportImport constructor.
     * @param $companyId
     */
    public function __construct($companyId)
    {

        $this->residentRepository = app('App\ARP\Resident\Repositories\ResidentRepository');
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
            if($index > 0){ $this->index = $index;
                $facility = $this->getFacility($row);
                $resident = $this->getResident($row, $facility);

                $balance = $row[9] > 0 ? $this->getBalance($row, $facility, $resident) : NULL;
                $this->importNote($row, $resident, $balance);
            }
        }
    }

    /**
     * @param $companyId
     */
    private function getCompany($companyId)
    {
        $this->company = $this->companyRepository->getBy('external_id', $companyId);
    }

    /**
     * @param $row
     * @param $facility
     * @return mixed
     */
    private function getResident($row, $facility)
    {
        return  Resident::firstOrCreate(
            [ 'facility_code_resident_id' => trim($row[2]).'_'.trim($row[6]), 'company_id' => $this->company->id],
            [
                'resident_id' => trim($row[6]),
                'facility_id' => $facility->id,
                'last_name' => trim($row[3]),
                'first_name' => trim($row[4]),
                'middle_name' => trim($row[5]),
                'birth_date' => $this->formatData($row[7]),
                'discharged_date' => $this->formatData($row[8]),
            ]
        );
    }

    /**
     * @param $row
     * @param $facility
     * @param $resident
     * @return mixed
     */
    private function getBalance( $row, $facility, $resident)
    {
        $payerType = $this->getPayerType($row);
        $payer = $this->getPayer($row, $payerType);

        return Balance::withTrashed()->firstOrCreate([
            'company_id' => $this->company->id,
            'resident_id' => $resident->id,
            'facility_id' => $facility->id,
            'payer_id' => $payer->id
        ]);
    }

    /**
     * @param $row
     * @return mixed
     */
    private function getFacility($row)
    {
        return  Facility::firstOrCreate(
            [ 'code' => trim($row[2]), 'company_id' => $this->company->id],
            ['name' => trim($row[1])]
        );
    }

    /**
     * @param $row
     * @return mixed
     */
    private function getPayerType($row)
    {
        return $this->payerTypeRepository->updateOrCreate(
            ['name' => trim($row[14]), 'company_id' => $this->company->id],
            []
        );
    }

    /**
     * @param $row
     * @param $payerType
     * @return mixed
     */
    private function getPayer($row, $payerType)
    {
        return $this->payerRepository->updateOrCreate(
            [
                'company_id' => $this->company->id,
                'code' => trim($row[11]),
                'code2' => trim($row[12]),
                'desc' => trim($row[13]),
                'type_id' => $payerType->id,
                'account' => trim($row[15]),
            ],
            []
        );
    }

    /**
     * @param $date
     * @return null|string
     */
    private function formatData($date)
    {
        if($date != 'NULL'){
            return Carbon::createFromFormat('Y-m-d', substr($date, 0, 10))->toDateTimeString();
        }
        return Null;
    }

    /**
     * @param $date
     * @return null|string
     */
    public function formatDataForNote($date)
    {
        if($date != 'NULL'){
            return Carbon::createFromFormat('Y-m-d H:i', substr($date, 0, 16))->toDateTimeString();
        }
        return Null;
    }

    /**
     * @param $row
     * @param $resident
     * @param $balance
     */
    private function importNote($row, $resident, $balance)
    {
        if($balance){
            $note = $this->getNote($row, $resident, $balance->id);
            if(!$note){
                $note = $this->getNote($row, $resident, NULL);
                $note ? $note->update(['balance_id' => $balance->id]) : $this->createNote($row, $resident, $balance);
            }
        } else {
            $note = $this->getNote($row, $resident, NULL);
            $note ? : $this->createNote($row, $resident, $balance);
        }
    }

    private function getNote($row, $resident, $balanceId){
        $note = NoteEMR::firstWhere([
            'note' => trim($row[19]),
            'date' => $this->formatDataForNote($row[17]),
            'created_by' => trim($row[18]),
            'type' => trim($row[22]),
            'resident_id' => $resident->id,
            'balance_id' => $balanceId,
        ]);
        return $note;
    }
    private function createNote($row, $resident, $balance){
        NoteEMR::create([
            'note' => trim($row[19]),
            'date' => $this->formatDataForNote($row[17]),
            'created_by' => trim($row[18]),
            'type' => trim($row[22]),
            'resident_id' => $resident->id,
            'balance_id' => $balance ? $balance->id : NULL,
        ]);
    }
}
