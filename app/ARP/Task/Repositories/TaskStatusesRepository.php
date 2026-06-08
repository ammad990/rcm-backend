<?php namespace App\ARP\Task\Repositories;

use Carbon\Carbon;

interface TaskStatusesRepository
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

    public function fetchAllForCompany($filters = []);

    public function getByOriginalName($originalStatusName);

    public function getByCode($code);

    public function getByCategory($category, $companyId = null, $enabledOnly = false);

    public function getDefault($companyId = null);
}
