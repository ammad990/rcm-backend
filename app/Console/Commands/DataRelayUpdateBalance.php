<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\DataRelayNotes;
use App\Models\Payer;
use App\Models\PayerType;
use App\Models\Balance;
use App\Models\Facility;
use App\Models\Resident;

use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;

class DataRelayUpdateBalance extends Command
{
    protected $signature = 'update:DataRelayBalance {company_code}';
    protected $description = 'Update Balance Id';

    protected $facilityRepository;
    protected $payerTypeRepository;
    protected $payerRepository;
    protected $balanceRepository;

    protected $facilities = [];
    protected $residents = [];
    private $payerTypes = [];
    protected $payers = [];
    protected $companyId;

    public function __construct()
    {
        parent::__construct();
        $this->facilityRepository = app('App\ARP\Facility\Repositories\FacilityRepository');
        $this->payerTypeRepository = app('App\ARP\Payer\Repositories\PayerTypeRepository');
        $this->payerRepository = app('App\ARP\Payer\Repositories\PayerRepository');
        $this->balanceRepository = app('App\ARP\Balance\Repositories\BalanceRepository');
    }

    public function handle()
    {
        $companyCode = $this->argument('company_code');
        $company = Company::where('external_id', $companyCode)->first();

        if (!$company) {
            $this->error("Company with code {$companyCode} not found.");
            return Command::FAILURE;
        }

        $this->companyId = $company->id;
        $this->loadRelatedData();

        $data = DataRelayNotes::select(
            'id', 'facility_name', 'facility_code', 'resident_code', 'payer_name',
            'payer_id', 'payer_code', 'payer_code2', 'payer_type', 'balance_id',
            'activity_id', 'payer_type', 'template_name'
        )
        ->where('company_id', $this->companyId)
        ->whereNull('balance_id')
        ->get();

        if ($data->isEmpty()) {
            $this->info('No data to process.');
            return Command::SUCCESS;
        }

        $startTime = microtime(true);
        $count = 0;
        foreach ($data as $row) {
            $count++;
            $this->info($count." activity_id =".$row->activity_id);
            $facility = $this->findFacility($row->facility_code);
            if (!$facility) continue;
            $resident = $this->findResident($row->resident_code, $facility->id);
            if (!$resident) continue;
            $payer = $this->findOrCreatePayer($row);
            if (!$payer) continue;
            $balance = $this->findBalance($resident, $facility, $payer, $row->balance);
            if ($balance) {
                $this->balanceRepository->increaseEMRNotes($resident->id, $balance->id);
                $row->update(['balance_id' => $balance->id, 'resident_id' => $resident->id]);
            } else {
                $row->update(['balance_id' => 0, 'resident_id' => $resident->id]);
            }
        }

        $this->logExecutionTime($startTime);
        return Command::SUCCESS;
    }

    protected function loadRelatedData()
    {
        $this->facilities = Facility::where('company_id', $this->companyId)->where('enabled', 1)->get();
        $this->residents = Resident::where('company_id', $this->companyId)->get();
        $this->payers = Payer::where([
            'company_id' => $this->companyId,
        ])->orderBy('id', 'asc')->get()
        ->mapWithKeys(function (Payer $payer) {
            $key = $payer->code.'_'.$payer->code2;
            return [$key => $payer];
        });

        $this->payerTypes = PayerType::where('company_id', $this->companyId)->get();
        $this->balances = Balance::withTrashed()->where('company_id', $this->companyId)->get();
    }

    protected function findFacility($facilityCode)
    {
        return $this->facilities->where('code', $facilityCode)->first();
    }

    protected function findResident($residentCode, $facilityId)
    {
        return $this->residents->where('resident_id', $residentCode)
                                     ->where('facility_id', $facilityId)
                                     ->where('company_id', $this->companyId)
                                     ->first();
    }

    protected function findOrCreatePayer($row)
    {
        if ($row->payer_id !== '-2') {
            $payer = null;
            if (isset($this->payers[trim($row->payer_code).'_'.trim($row->payer_code2)])) {
                $payer = $this->payers[trim($row->payer_code).'_'.trim($row->payer_code2)];
            }
            return $payer;
        }
        return $this->payers->first(fn($item) => stripos($item->desc, $row->template_name) === 0);
    }

    protected function findBalance($resident, $facility, $payer, $amount = null)
    {
        $conditions = [
            'company_id' => $this->companyId,
            'resident_id' => $resident->id,
            'facility_id' => $facility->id,
            'payer_id' => $payer->id,
        ];
        if ($amount) {
            $conditions['total'] = $amount;
            unset($conditions['payer_id']);
        }

        return $this->balanceRepository->getWhereWithTrashed($conditions);
    }

    public function getPayerType($payerTypeName)
    {
        return $this->payerTypeRepository->updateOrCreate(
            ['name' => trim($payerTypeName), 'company_id' => $this->companyId],
            []
        );
    }

    protected function getPayer($payerType, $code, $code2, $desc)
    {
        return $this->payerRepository->updateOrCreate(
            [
                'company_id' => $this->companyId,
                'code' => trim($code),
                'desc' => trim($desc),
            ],
            [
                'code' => trim($code),
                'desc' => trim($desc),
            ]
        );
    }

    protected function logExecutionTime($startTime)
    {
        $totalExecutionTime = microtime(true) - $startTime;
        $this->info("Total execution time: {$totalExecutionTime} seconds\n");
    }
}