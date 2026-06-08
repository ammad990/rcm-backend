<?php

namespace App\ARP\Task\Repositories;

use App\Models\TaskStatuses;

use App\Models\CompanyTaskStatuses;

use App\Traits\TableFilters;

use App\ARP\DbRepository;
use Illuminate\Support\Arr;
use Auth;


class DbTaskStatusesRepository extends DbRepository implements TaskStatusesRepository
{
    use TableFilters;

    /** @var  User $model */
    protected $model;

    public function __construct(CompanyTaskStatuses $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForCompany($filters = [])
    {
        $query = $this->filterByCompany($this->model);
        if (Arr::has($filters, 'enabled')) {
            $query->where('enabled', $filters['enabled']);
        }
        return $query->with('status')->orderBy('list_order')->get();
    }

    /**
     * @param $category
     * @param null $companyId
     * @return mixed
     */
    public function getByCategory($category, $companyId = null, $enabledOnly = false)
    {
        $query = $this->filterByCompany($this->model, $companyId);
        if ($enabledOnly) {
            $query->where('enabled', true);
        }
        return $query->whereHas('status', function ($query) use ($category) {
            return $query->where('category', '=', $category);
        })->get();
    }

    /**
     * @param $originalStatusName
     * @return mixed
     */
    public function getByOriginalName($originalStatusName)
    {
        $query = $this->filterByCompany($this->model);
        return $query->whereHas('status', function ($query) use ($originalStatusName) {
            return $query->where('name', '=', $originalStatusName);
        })->get();
    }

    /**
     * @param $code
     * @return mixed
     */
    public function getByCode($code)
    {
        $query = $this->filterByCompany($this->model);
        return $query->whereHas('status', function ($query) use ($code) {
            return $query->where('code', '=', $code);
        })->get();
    }

    /**
     * @return mixed
     */
    public function getDefault($companyId = Null)
    {
        $query = $this->filterByCompany($this->model, $companyId)
            ->where('enabled', true)
            ->with('status');

        $todo = (clone $query)->whereHas('status', function ($q) {
            $q->where('name', 'To Do');
        })->first();


        if ($todo) {
            return $todo;
        }

        return (clone $query)->whereHas('status', function ($q) {
            $q->where('name', 'Working');
        })->first();
    }
}
