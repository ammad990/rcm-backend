<?php namespace App\ARP\Workflow\Repositories;

use Carbon\Carbon;

interface WorkflowTemplateRepository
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
    public function fetchAll($filters = []);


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
     * @param $companyId
     * @param string $attachedTo
     * @return mixed
     */
    public function getNames($companyId, $attachedTo = '');

    /**
     * @param $companyId
     * @param $reportId
     * @param $state
     * @param $attachedTo
     * @return mixed
     */
    public function getByTypeOfCreation($companyId, $reportId, $state, $attachedTo);
}
