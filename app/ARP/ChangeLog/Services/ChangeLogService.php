<?php
namespace App\ARP\ChangeLog\Services;

use App\Models\ChangeLog;

use App\ARP\ChangeLog\Repositories\ChangeLogRepository;

use Auth;

class ChangeLogService
{
    /**
     * @var ChangeLogRepository
     */
    protected $changeLogRepository;

    /**
     * @var FacilityUserService
     */
    protected $facilityUserService;
    /**
     * ChangeLogService constructor.
     */
    public function __construct(ChangeLogRepository $changeLogRepository)
    {
        $this->changeLogRepository = $changeLogRepository;
    }

    /**
     * @param $model
     * @param $note
     * @return mixed
     */
    public function createChangeLog($model, $event, $newData = [], $oldData = [], $comment = NULL)
    {
        switch ($event){
            case 'update':
                $this->writeUpdateEvent($model, $event, $newData, $oldData, $comment);
                break;
            case 'create':
                $this->writeCreateEvent($model, $event, $newData, $comment);
                break;
            case 'reorder':
                $this->writeReorderEvent($model, $event, $newData, $oldData, $comment);
                break;
            case 'delete':
                $this->writeDeleteEvent($model, $event, $comment);
                break;

        }
    }

    /**
     * @param $model
     * @param $event
     * @param array $data
     * @param null $comment
     */
    private function writeUpdateEvent($model, $event, $newData = [], $oldData = NULL, $comment = NULL)
    {
        foreach ($newData as $fieldName => $value){
            $model->changeLogs()->create([
                'editor_id' => Auth::user()->id,
                'event' => $event,
                'field_name' => $fieldName,
                'old_value' => $oldData->{$fieldName},
                'new_value' => $value,
                'comment' => $comment,
            ]);
        }
    }

    /**
     * @param $model
     * @param $event
     * @param array $newData
     * @param null $comment
     */
    private function writeCreateEvent($model, $event, $newData = [], $comment = NULL)
    {
        foreach ($newData as $fieldName => $value){
            $model->changeLogs()->create([
                'editor_id' => Auth::user()->id,
                'event' => $event,
                'field_name' => $fieldName,
                'new_value' => $value,
                'comment' => $comment,
            ]);
        }
    }

    /**
     * @param $model
     * @param $event
     * @param $oldData
     * @param $newData
     * @param null $comment
     */
    private function writeReorderEvent($model, $event, $newData, $oldData, $comment = NULL)
    {
        $model->changeLogs()->create([
            'editor_id' => Auth::user()->id,
            'event' => $event,
            'field_name' => 'order',
            'old_value' => $oldData->order,
            'new_value' => $newData->order,
            'comment' => $comment,
        ]);
    }

    /**
     * @param $model
     * @param $event
     * @param null $comment
     */
    private function writeDeleteEvent($model, $event, $comment = NULL)
    {
        $model->changeLogs()->create([
            'editor_id' => Auth::user()->id,
            'event' => $event,
            'comment' => $comment,
        ]);
    }
}
