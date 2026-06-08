<?php namespace App\ARP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

abstract class DbRepository
{

    /**
     * @var Model $model
     */
    protected $model;

    /**
     * DbRepository constructor.
     * @param Model $model
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * @param $id
     * @return Model
     * @throws ModelNotFoundException
     */
    public function getById($id)
    {
        return $this->model->findOrFail($id);
    }

    /**
     * @param array $where
     * @return mixed
     */
    public function getWhere($where = [])
    {
        return $this->model->where($where)->first();
    }

    /**
     * @return Collection
     */
    public function fetchAll()
    {
        return $this->model->all();
    }

    /**
     * @param array $data
     * @return Model
     */
    public function createNew($data = [])
    {
        return new $this->model($data);
    }

    /**
     * @param $id
     * @return bool|null
     * @throws \Exception
     */
    public function delete($id)
    {
        return $this->getById($id)->delete();
    }

    /**
     * @param array $ids
     * @return int
     * @throws \Exception
     */
    public function destroy(array $ids)
    {
        return $this->model->destroy($ids);
    }

    /**
     * @param $field
     * @param $value
     * @return Model
     * @throws ModelNotFoundException
     */
    public function getBy($field, $value)
    {
        return $this->model->where($field, '=', $value)->firstOrFail();
    }

    /**
     * @param Model $object
     * @return bool
     */
    public function save($object)
    {
        return $object->save();
    }

    /**
     * @param Model $object
     * @return bool|null
     * @throws \Exception
     */
    public function remove($object)
    {
        return $object->delete();
    }
}
