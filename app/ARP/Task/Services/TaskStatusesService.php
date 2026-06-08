<?php
namespace App\ARP\Task\Services;

use App\ARP\Task\Repositories\TaskStatusesRepository;

use App\Models\CompanyTaskStatuses;
use App\Models\TaskStatuses;
use Exception;
use Illuminate\Support\Facades\Cache;

class TaskStatusesService
{
    /**
     * @var TaskRepository
     */
    protected $taskRepository;
    private $taskStatusesRepository;

    /**
     * TaskStatusesService constructor.
     * @param TaskStatusesRepository $taskStatusesRepository
     */
    public function __construct(TaskStatusesRepository $taskStatusesRepository)
    {
        $this->taskStatusesRepository = $taskStatusesRepository;
    }

    /**
     * @param array $filters
     * @return mixed
     */
    public function getStatuses($filters = [])
    {
        if(!auth()->check()){
            throw new Exception(__('auth.unauthenticated'), '401');
        }

        ksort($filters);
        return $this->taskStatusesRepository->fetchAllForCompany($filters);
    }

    /**
     * @param $originalStatusName
     * @return mixed
     * @throws Exception
     */
    public function getStatusByOriginalName($originalStatusName)
    {
        if(!auth()->check()){
            throw new Exception(__('auth.unauthenticated'), '401');
        }

        //cache str name exampla: "task-statuses/company-id=1/originalStatusName=Working"
        $rememberKey = 'task-statuses/company-id='.auth()->user()->company_id.'/originalStatusName='.$originalStatusName;
        return  Cache::rememberForever($rememberKey, function () use($originalStatusName) {
            return $this->taskStatusesRepository->getByOriginalName($originalStatusName)->first();
        });

    }

    /**
     * @param $code
     * @return mixed
     * @throws Exception
     */
    public function getStatusByCode($code)
    {
        if(!auth()->check()){
            throw new Exception(__('auth.unauthenticated'), '401');
        }

        $rememberKey = 'task-statuses/company-id='.auth()->user()->company_id.'/code='.$code;
        return  Cache::rememberForever($rememberKey, function () use($code) {
            return $this->taskStatusesRepository->getByCode($code)->first();
        });
    }

    /**
     * @param $category
     * @param $companyId
     * @return mixed
     */
    public function getStatusCodesByCategory($category, $companyId = null, $enabledOnly = false)
    {
        $companyId ? : $companyId = auth()->user()->company_id;

        //cache str name example: "task-statuses-company-id=1/category=done"
        $rememberKey = 'task-statuses/company-id='.$companyId.'/category='.$category;

        return Cache::rememberForever($rememberKey, function () use($category, $companyId, $enabledOnly) {
            return $this->taskStatusesRepository->getByCategory($category, $companyId, $enabledOnly)->pluck('status.code')->toArray();
        });
    }

    /**
     * @return mixed
     */
    public function getDefaultStatus($companyId = null){
        $companyId ? : $companyId = auth()->user()->company_id;
        return $this->taskStatusesRepository->getDefault($companyId);
    }

    public function update(array $statuses, int $userId): void
    {
        foreach ($statuses as $statusData) {
            if (!isset($statusData['id'])) {
                continue;
            }

            CompanyTaskStatuses::where('id', $statusData['id'])->update(array_filter([
                'enabled' => $statusData['enabled'] ?? null,
                'list_order' => $statusData['list_order'] ?? null,
                'updated_at' => now(),
                'updated_by' => $userId,
            ], fn($v) => $v !== null));
        }
        // clear cache for not done statuses so TO DO statuses will be updated
        Cache::forget('task-statuses/company-id='.auth()->user()->company_id.'/category='.TaskStatuses::STATUS_CATEGORY_NOT_DONE);
    }
}
