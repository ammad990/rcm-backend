<?php namespace App\ARP\Balance\Repositories;

use Carbon\Carbon;

interface BalanceRepository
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
     * @return mixed
     */
    public function getWhereWithTrashed($where = []);

    /**
     * @param array $filters
     * @param bool $hasWorkflow
     * @return mixed
     */
    public function fetchAllForRole($filters = [], $hasWorkflow = false);

    /**
     * @param string $id
     * @return mixed
     */
    public function fetchBalanceById($id);

    /**
     * @param array $filters
     * @param bool $hasWorkflow
     * @return mixed
     */
    public function fetchAllForRoleOrderByPayerTypePayerNameResidentName($filters = [], $hasWorkflow = false);

//    /**
//     * @param $companyId
//     * @return mixed
//     */
//    public function getArchive($companyId);

    /**
     * @param $companyId
     * @param $beforeDate
     * @return mixed
     */
    public function toArchive($companyId, $beforeDate);

    /**
     * @param array $filters
     * @return mixed
     */
    public function balancesTotalWhichHaveWorkflows($filters = []);

    /**
     * @param array $filters
     * @param $excludedIds
     * @return mixed
     */
    public function balancesTotalWithoutWorkflows($filters = [], $excludedIds = []);

    /**
     * @return mixed
     */
    public function maxBalanceAndBuckets();

    /**
     * @param array $where
     * @return mixed
     */
    public function getFirst($where = []);
}
