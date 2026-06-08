<?php namespace App\ARP\Workflow\Repositories;

use Carbon\Carbon;

interface WorkflowBuilderRepository
{
    public function createNew($data = []);
    public function save($object);
}
