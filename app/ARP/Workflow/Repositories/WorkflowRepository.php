<?php namespace App\ARP\Workflow\Repositories;

use Carbon\Carbon;

interface WorkflowRepository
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
     * @param array $balanceIds
     * @return mixed
     */
    public function toArchiveByBalances(array $balanceIds);

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForRole($filters = []);

    /**
     * @param $balanceId
     * @return mixed
     */
    public function getActiveWorkflowByBalance($balanceId);

    public function getActiveTasksCount($workflowTemplateId);

    public function workflowsBalancesBucketsTotalSum($filters, $statusesCode, $forBucket = true, $forDetailedReport = false);

    public function workflowsBalancesBucketWithoutTasks($filters, $workflowTemplatesWithoutTasks = [], $forDetailedReport = false);

    public function setWorkflowAttachTo($attachToType);
}
