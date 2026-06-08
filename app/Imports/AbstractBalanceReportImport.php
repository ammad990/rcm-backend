<?php
namespace App\Imports;

use App\Models\Import;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

abstract class AbstractBalanceReportImport extends AbstractReportImport
{
    protected $balanceRepository;
    protected $balanceService;
    private $payerTypeRepository;
    protected $payerRepository;
    protected $payerService;

    protected $isNeedUpdateBalances = true;
    private $payerTypes = [];
    protected $payers = [];

    /**
     * AbstractBalanceReportImport constructor.
     * @param $reportId
     * @param $importId
     */
    public function __construct($reportId, $importId)
    {
        parent::__construct($reportId, $importId);

        $this->balanceRepository = app('App\ARP\Balance\Repositories\BalanceRepository');
        $this->balanceService = app('App\ARP\Balance\Services\BalanceService');
        $this->payerTypeRepository = app('App\ARP\Payer\Repositories\PayerTypeRepository');
        $this->payerRepository = app('App\ARP\Payer\Repositories\PayerRepository');
        $this->payerService = app('App\ARP\Payer\Services\PayerService');
    }

    /**
     *
     * @return mixed
     */
    protected function getCompaniesId()
    {
        return $this->company->id;
    }

    /**
     * @param $payerTypeName
     * @return mixed
     */
    protected function getPayerType($payerTypeName)
    {
        $payerTypeName = trim($payerTypeName);
        if(Arr::has($this->payerTypes, $payerTypeName)){
            return $this->payerTypes[$payerTypeName];
        } else {
            return $this->payerTypes[$payerTypeName] = $this->payerTypeRepository->updateOrCreate(
                ['name' => trim($payerTypeName), 'company_id' => $this->company->id],
                []
            );
        }
    }

    /**
     * @param $payerType
     * @param $code
     * @param $code2
     * @param $desc
     * @param $account
     * @return mixed
     */
    protected function getPayer($payerType, $code, $code2, $desc, $account)
    {
        if(Arr::has($this->payers, $payerType.'_'.$code.'_'.$code2)){
            return $this->payers[$payerType.'_'.$code.'_'.$code2];
        } else {
            return $this->payers[$payerType.'_'.$code.'_'.$code2] = $this->payerRepository->updateOrCreate(
                [
                    'company_id' => $this->company->id,
                    'code' => trim($code),
                    'code2' => trim($code2),
                ],
                [
                    'desc' => trim($desc),
                    'type_id' => $payerType ? $payerType->id : null,
                    'account' => trim($account),
                ]
            );
        }
    }

     /**
     * @param $row
     * @param $resident
     * @param $facility
     * @param $payer
     * @return bool|mixed
     */
    protected function balanceStoreOrUpdate($row, $resident, $facility, $payer)
    {
        $balance = $this->balanceRepository->getWhereWithTrashed([
            'company_id' => $this->company->id,
            'resident_id' => $resident->id,
            'facility_id' => $facility->id,
            'payer_id' => $payer->id
        ]);
        $balance = $balance ? $this->balanceUpdate($row, $resident, $balance, $facility, $payer)
            : $this->balanceStore($row, $resident, $facility, $payer);
        return $balance;
    }

    /**
     * @param $rows
     * @return bool
     */
    protected function fileValidation($rows, $headerRowNumber = 0)
    {
        $this->import->update(['rows' => $rows->count()]);

        if(!$this->fileValidationStructure($rows[$headerRowNumber])){
            return false;
        }
        if(!$this->fileValidationCountRows($rows, 7)){
            return false;
        }

        $this->import->update(['error' =>NULL]);
        return true;
    }

    protected function afterImport($eventText = false)
    {
        if($this->isNeedUpdateBalances){
            $this->balanceService->moveBalancesToArchive($this->company->id, $this->import->created_at);
            $this->payerService->recalculatePayerActiveSum($this->company->id);
        }

        $this->workflowService->archiveTasksByDeletedBalanceIds($this->company->id);

        $this->sendWorkflowsAssignedNotifications();

        $this->import->update([
            'state' => Import::STATE_FINISH_IMPORT,
            'event' => $eventText ? $eventText : ($this->isNeedUpdateBalances ? Import::EVENT_UPDATE_BALANCES : null),
        ]);
    }
    /**
     * @param $resident
     * @param $facility
     * @param $template
     * @return bool|mixed
     */
    protected function getPayerWithTemplateName($resident, $facility, $template)
    {
        $payer = $this->payerRepository->getPayerWithTemplate($template, $this->company->id);
        return $payer;
    }
}
