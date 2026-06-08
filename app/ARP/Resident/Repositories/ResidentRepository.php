<?php namespace App\ARP\Resident\Repositories;

use Carbon\Carbon;
use App\Models\Resident;
use Illuminate\Http\Request;

interface ResidentRepository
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
     * @param $field
     * @param $value
     * @return mixed
     */
    public function firstWhere($field, $value);

    /**
     * @param array $filters
     * @return mixed
     */
    public function fetchAllForRole($filters = []);

    /**
     * @return mixed
     */
    public function getWithBalancesForRole();

    /**
     * @param Request $request
     * @return mixed
     */
    public function getResidentsOnly(Request $request);

    /**
     * @return mixed
     */
    public function getResidentBalance(Resident $resident);

    /**
     * @param $id
     * @return mixed
     */
    public function getTotalForResident($id);

    /**
     * @param Request $request
     * @return mixed
     */
    public function getResidentsWithBalances(Request $request);

    /**
     * @param Request $request
     * @return mixed
     */
    public function getResidentsWithBuckets(Request $request);
}
