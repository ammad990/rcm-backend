<?php namespace App\ARP\Staff\Repositories;

use App\Models\Role;
use App\Models\Staff;

use App\ARP\DbRepository;

use App\Traits\TableFilters;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Auth;


class DbStaffRepository extends DbRepository implements StaffRepository
{
    use TableFilters;

    /** @var  User $model */
    protected $model;

    public function __construct(Staff $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $where
     * @param array $data
     * @return mixed
     */
    public function updateOrCreate($where = [], $data = [])
    {
        return $this->model->updateOrCreate($where, $data);
    }

    public function fetchAllForCompany($filters)
    {
        $companyId = Auth::user()->company_id;
        $query = Arr::has($filters, 'with_deleted') && $filters['with_deleted'] ?
            $this->model->withTrashed()->where('company_id', '=', $companyId) :
            $this->model->where('company_id', '=', $companyId);
        $query->where('active', 1);
        return $query->get();
    }
}
