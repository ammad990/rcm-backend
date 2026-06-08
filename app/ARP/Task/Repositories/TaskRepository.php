<?php namespace App\ARP\Task\Repositories;

use Carbon\Carbon;

interface TaskRepository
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
     * @param array $workflowIds
     * @return mixed
     */
    public function toArchiveByWorkflows(array $workflowIds);

    /**
     * @param array $balanceIds
     * @return mixed
     */
    public function toArchiveByBalanceIds(array $balanceIds, $companyId = null);

    /**
     * @param int $companyId
     * @return mixed
     */
    public function toArchiveTasksByDeletedBalanceIds($companyId);

    /**
     * @param array $workflowIds
     * @return mixed
     */
    public function toArchiveBulkByWorkflows(array $workflowIds);

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForRole($filters = []);

    /**
     * @param $userId
     * @param $status
     * @return mixed
     */
    public function getCountTasksForUser($userId, $status);

    /**
     * @param $userId
     * @param array $statusesCode
     * @return mixed
     */
    public function getCountTasksByStatusesForUser($userId, $statusesCode = []);

    /**
     * @param array $ownerIds
     * @param array $statusesCode
     * @return mixed
     */
    public function findUserWithMinCountTasks($ownerIds = [], $statusesCode = []);
}
