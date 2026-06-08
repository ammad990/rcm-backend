<?php namespace App\ARP\Workflow\Repositories;

use Carbon\Carbon;

interface WorkflowBucketRepository
{
    public function createNew($data = []);
    public function save($object);
}
