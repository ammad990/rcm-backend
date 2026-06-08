<?php
namespace App\ARP\Staff\Services;

use App\Models\Staff;

use App\ARP\Staff\Repositories\StaffRepository;

use App\Traits\TableFilters;

use Auth;


class StaffService
{
    use TableFilters;

    /**
     * @var staffRepository
     */
    protected $staffRepository;

    /**
     * PayerController constructor.
     * @param PayerRepository $payerRepository
     */
    public function __construct(StaffRepository $staffRepository)
    {
        $this->staffRepository = $staffRepository;
    }

    public function getUsers($filters = [])
    {
        return $this->staffRepository->fetchAllForCompany($filters);
    }
}
