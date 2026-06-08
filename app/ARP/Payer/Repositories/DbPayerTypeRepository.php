<?php namespace App\ARP\Payer\Repositories;

use App\Models\PayerType;

use App\ARP\DbRepository;

use Auth;

class DbPayerTypeRepository extends DbRepository implements PayerTypeRepository
{
    /** @var  User $model */
    protected $model;

    public function __construct(PayerType $model)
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

    public function getPayersType($companyId)
    {
        return $this->model
            ->where('name', 'not like', '')
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->distinct()
            ->get();
    }
}
