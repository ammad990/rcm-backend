<?php
namespace App\ARP\Payer\Services;

use App\ARP\Payer\Repositories\PayerTypeRepository;

use Auth;

class PayerTypeService
{
    /**
     * @var PayerRepository
     */
    protected $payerTypeRepository;

    /**
     * PayerService constructor.
     * @param PayerTypeRepository $payerTypeRepository
     */
    public function __construct(PayerTypeRepository $payerTypeRepository)
    {
        $this->payerTypeRepository = $payerTypeRepository;
    }

    /**
     * @return mixed
     */
    public function getPayersType()
    {
        return $this->payerTypeRepository->getPayersType(Auth::user()->company_id);
    }

}
