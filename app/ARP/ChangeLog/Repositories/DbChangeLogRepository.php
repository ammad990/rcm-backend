<?php namespace App\ARP\ChangeLog\Repositories;

use App\Models\ChangeLog;

use App\ARP\DbRepository;

use Auth;

class DbChangeLogRepository extends DbRepository implements ChangeLogRepository
{
    /** @var  ChangeLog $model */
    protected $model;

    public function __construct(ChangeLog $model)
    {
        parent::__construct($model);
    }

}
