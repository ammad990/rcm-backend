<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskInboxUtilsController extends Controller
{

    /**
     * @param $utilType
     * @return JsonResponse
     */
    public function __invoke($utilType): JsonResponse
    {
        $utilCollection = $this->getBaseQuery()->get();
        $result = [];
        switch ($utilType) {
            case 'created_by':
                $result = $this->getCreatedBy($utilCollection);
                break;
            case 'owners':
                $result = $this->getOwners();
                break;
            case 'task_names':
                $result = $utilCollection->pluck('task_name')->unique()->values();
        }

        return response()->json($result);
    }

    /**
     * @return Collection
     */
    private function getOwners(): Collection
    {
        return User::where('company_id', Auth::user()->company->id)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'code' => $item->id,
                'name' => "{$item->first_name} {$item->last_name}",
                'toShow' => "{$item->first_name} {$item->last_name}"
            ];
        });
    }


    /**
     * @return Builder
     */
    private function getBaseQuery(): Builder
    {
        return DB::table('tasks')
            ->select([
                DB::raw('CONCAT(owners.first_name, " ", owners.last_name) as owner_full_name'),
                DB::raw('CONCAT(creators.first_name, " ", creators.last_name) as creator_full_name'),
                'creators.id as creator_id',
                'tasks.name as task_name',
            ])
            ->leftJoin('workflows', 'tasks.workflow_id', '=', 'workflows.id')
            ->leftJoin('residents', 'tasks.resident_id', '=', 'residents.id')
            ->leftJoin('users as owners', 'tasks.owner_id', '=', 'owners.id')
            ->leftJoin('users as creators', 'tasks.user_id', '=', 'creators.id')
            ->where('tasks.state', Task::STATE_ACTIVE)->whereNull('workflows.deleted_at')
            ->where('residents.company_id', Auth::user()->company_id)
            ->distinct();
    }

    private function getCreatedBy(Collection $utilCollection)
    {
        $result = $utilCollection->map(function ($item) {
            return [
                'id' => $item->creator_id,
                'code' => $item->creator_id,
                'name' => $item->creator_full_name,
                'toShow' => $item->creator_full_name,
            ];
        })->unique()->values();
        return $result;
    }
}
