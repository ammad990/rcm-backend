<?php
namespace App\ARP\Payer\Services;

use App\Models\Payer;

use App\ARP\Payer\Repositories\PayerRepository;

use App\Traits\TableFilters;

use Auth;


class PayerService
{
    use TableFilters;

    /**
     * @var PayerRepository
     */
    protected $payerRepository;

    /**
     * PayerController constructor.
     * @param PayerRepository $payerRepository
     */
    public function __construct(PayerRepository $payerRepository)
    {
        $this->payerRepository = $payerRepository;
    }

    public function getPayers($filters = [])
    {
        $filters = $this->prepareFilters($filters);
        return $this->payerRepository->fetchAllCompany($filters);
    }

    public function getPayersTotal()
    {
        return $this->payerRepository->getTotalGroupByPayer(Auth::user()->company_id);
    }

    public function recalculatePayerActiveSum($companyId)
    {
        $payers = Payer::where('company_id', $companyId)->get();
        $payers->each(function($payer){
            $payer->update(['active_ar_sum' => $payer->balances()->where('total', '>', 0)->sum('total')]);
        });
    }
}
