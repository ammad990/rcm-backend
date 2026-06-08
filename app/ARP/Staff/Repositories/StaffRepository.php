<?php namespace App\ARP\Staff\Repositories;

use Carbon\Carbon;

interface StaffRepository
{
    /**
     * @param $id
     * @return mixed
     * @throws \RuntimeException
     */
    public function getById($id);

    /**
     * @param array $where
     * @return mixed
     */
    public function getWhere($where = []);

    /**
     * @return mixed
     */
    public function fetchAll();


    /**
     * @param array $data
     * @return mixed
     */
    public function createNew($data = []);

    /**
     * @param $object
     * @return bool
     */
    public function save($object);

    /**
     * @param array $where
     * @param array $data
     * @return mixed
     */
    public function updateOrCreate($where = [], $data = []);
}
