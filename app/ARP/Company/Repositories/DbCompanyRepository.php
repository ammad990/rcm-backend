<?php namespace App\ARP\Company\Repositories;

use App\Models\Company;

use App\ARP\DbRepository;

use Auth;

class DbCompanyRepository extends DbRepository implements CompanyRepository
{
    /** @var  Company $model */
    protected $model;

    public function __construct(Company $model)
    {
        parent::__construct($model);
    }

}
