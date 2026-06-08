<?php namespace App\ARP\Payer\Repositories;

use Carbon\Carbon;

interface PayerRepository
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

    /**
     * @param array $where
     * @param array $data
     * @return mixed
     */
    public function updateOrCreate($where = [], $data = []);

    /**
     * @param $companyId
     * @return mixed
     */
    public function getTotalGroupByPayer($companyId);

    /**
     * @param $id
     * @return mixed
     */
    public function getTotalForPayer($id);
    /**
     * @param array $where
     * @return mixed
     */
    public function getFirst($where = []);
    /**
     * @param array $where
     * @return mixed
     */
    public function getLast($where = []);
}
