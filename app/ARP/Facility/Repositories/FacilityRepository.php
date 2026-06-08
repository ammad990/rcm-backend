<?php namespace App\ARP\Facility\Repositories;

use Carbon\Carbon;

interface FacilityRepository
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
     * @return mixed
     */
    public function fetchAllForCompany();

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForRole($filters = []);

    /**
     * @param array $data
     * @return mixed
     */
    public function createNew($data = []);

    /**
     * @param $id
     * @return bool|null
     * @throws \Exception
     */
    public function delete($id);

    /**
     * @param array $ids
     * @return int
     * @throws \Exception
     */
    public function destroy(array $ids);

    /**
     * @param $field
     * @param $value
     * @return mixed
     * @throws \RuntimeException
     */
    public function getBy($field, $value);

    /**
     * @param $object
     * @return bool
     */
    public function save($object);

    /**
     * @param $object
     * @return mixed
     * @throws \Exception
     */
    public function remove($object);

    /**
     * @param array $where
     * @param array $data
     * @return mixed
     */
    public function updateOrCreate($where = [], $data = []);

    /**
     * @param array $data
     * @return mixed
     */
    public function updateAll($facilitiesData = []);

    /**
     * @param array $ids
     * @return mixed
     */
    public function getByIds($ids = []);
}
