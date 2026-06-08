<?php namespace App\ARP\Setting\Repositories;

use App\Models\Setting;

use App\ARP\DbRepository;

use App\Traits\TableFilters;

class DbSettingRepository extends DbRepository implements SettingRepository
{
    use TableFilters;

    /** @var  Setting $model */
    protected $model;

    /**
     * DbSettingRepository constructor.
     * @param Setting $model
     */
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection|\Illuminate\Support\Collection|mixed
     */
    public function fetchAll($filters = [])
    {
        $query = $this->model;
        $query = $this->filterByCompany($query);
        $query = $this->filterByField($query, $filters, 'category_name', false, 'category_name');

        return $query->get();
    }
}
