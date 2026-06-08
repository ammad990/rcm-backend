<?php namespace App\ARP\Role\Repositories;

use Carbon\Carbon;

interface RoleRepository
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
     * @param $withRelations
     * @return mixed
     */
    public function fetchAllForCompany($withRelations = []);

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
     * @param $field
     * @param array $values
     * @return mixed
     */
    public function getWhereIn($field, $values = []);
}
