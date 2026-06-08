<?php

namespace App\ARP\Support\Repositories;

use App\Models\Support;

use App\ARP\DbRepository;

use Auth;

class DbSupportRepository extends DbRepository implements SupportRepository
{
    /** @var  Support $model */
    protected $model;

    public function __construct(Support $model)
    {
        parent::__construct($model);
    }
}
