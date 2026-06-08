<?php

namespace App\ARP\Note\Services;

use App\Models\BucketNotes;
use App\Models\Note;
use App\ARP\Note\Repositories\NoteRepository;
use App\ARP\Note\Services\MentionNoteService;
use App\Models\Task;
use App\Models\DataRelayNotes;
use App\Traits\BadgeTrait;
use App\Traits\TableFilters;
use App\ARP\Company\Services\CompanyService;
use App\Models\Company;
use App\Models\NoteEMR;
use Illuminate\Support\Arr;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NoteService
{
    use TableFilters, BadgeTrait;

    private const IMAGE_WIDTH = 400;

    /**
     * @var NoteRepository
     */
    protected $noteRepository;
    /*
    * @var $notedDate
    */
    protected $notesDate;
    /**
     * NoteService constructor.
     * @param NoteRepository $noteRepository
     *
     */
    public function __construct(NoteRepository $noteRepository)
    {
        $this->noteRepository = $noteRepository;
    }

    public function resizeNoteImage($message)
    {
        $pattern = '/width="(\d+)"/';
        $replace = 'width="' . self::IMAGE_WIDTH . '"';
        $message = preg_replace($pattern, $replace, $message);

        $pattern = '/<img src="(.*)">/';
        $replace = '<img width="' . self::IMAGE_WIDTH . '" src="$1">';
        $message = preg_replace($pattern, $replace, $message);

        return $message;
    }

    /**
     * @param $model
     * @param $note
     * @return mixed
     */
    public function createNote($model, $note, $taskId = null)
    {
        if (strlen($note)) {
            $user = Auth::user();
            $data = [
                'message' => $this->resizeNoteImage($note),
                'model_id' => $model->id,
                'user_id' => $user->id,
            ];
            if ($this->getNoteDate()) {
                $data['created_at'] = $this->getNoteDate();
            }
            Log::info("Resident Details - Create New Note at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}}");
            if ($taskId !== null) {
                $data['task_id'] = $taskId;
            }
            return $model->notes()->create($data);
        }
        return false;
    }

    public function updateNote(Note $note, $data)
    {
        try {
            !Arr::has($data, 'message') ?: $note->message = $data['message'];
            $note->update($data);
            $mentionService = new MentionNoteService($note);
        } catch (Exception $e) {
            throw new HttpResponseException(response()
                ->json(['message' => __('error.server_error')], 500));
        }
    }

    public function deleteImage($note)
    {
        if ($note instanceof BucketNotes) {
            $message = $note->note;
        } else {
            $message = $note->message;
        }
        $pattern = '~<img.*src=".*?amazonaws.com/(.*?)".*>~';
        preg_match_all($pattern, $message, $matches, PREG_PATTERN_ORDER);
        foreach ($matches[1] as $match) {
            Storage::disk('s3')->delete($match);
        }
    }

    public function destroyNote(Note $note)
    {
        try {
            $clonedNote = clone $note;

            $this->deleteImage($note);
            $note->delete();
            $this->updateNoteBatch($clonedNote);
        } catch (Exception $e) {
            throw new HttpResponseException(response()
                ->json(['message' => __('error.server_error')], 500));
        }
    }

    public function setNoteDate($date)
    {

        $this->notesDate = $date;
    }

    public function getNoteDate()
    {

        return $this->notesDate;
    }

    public function updateNoteBatch(Note $note){
        if ($note && $note?->notable) {
            switch ($note->notable_type) {
                case 'App\Models\Task':
                    $task = $note->notable;
                    $badge = $this->updateBadgeField($task->badge, 'Task Notes', $note, $note->notable_id);
                    $task->update(['badge' => $badge]);
                    if ($task?->balance_id && $task?->balance) {
                        $badge = $this->updateBalanceBadgeField($task->balance, $task->balance->badges, 'Task Notes', $note);
                        $task->balance->badges->update($badge->toArray());
                    }
                    break;
                case 'App\Models\Balance':
                    $balance = $note->notable;
                    $badge = $this->updateBalanceBadgeField($balance, $balance->badges, 'Balance Notes', $note);
                    $balance->badges->update($badge->toArray());
                    break;
                default:
                    Log::warning("Unhandled notable_type: {$note->notable_type}");
                    break;
            }
        } else {
            Log::error("Note or notable is null for note ID: {$note->id}");
        }
    }
    /**
     * @param $residentIds
     * @param $balanceIds
     * @return mixed
     */
    public function getEMRNotes($columns, $residentIds, $balanceIds = null)
    {
        return DataRelayNotes::select($columns)
            ->whereIn('resident_id', $residentIds)
            ->where(function ($query) use ($balanceIds) {
                if ($balanceIds) {
                    $query->whereNull('balance_id')
                        ->orWhereIn('balance_id', $balanceIds);
                }
            })
            ->distinct('id');
    }
    /**
     * Mark notes as unread for the given balance or specific bucket or task.
     *
     * @param Balance $balance
     * @param array $requestData
     * @return void
     */
    public function updateNotesStatus($watchObject, array $requestData)
    {
        $type = $requestData['type'] ?? null;
        $action = $requestData['action'] ?? 'mark_as_unread';
        $isRead = $action === 'mark_as_read';

        if ($type === 'task') {
            $badges = $watchObject->badge ?? [];
            $watchObject->badge = $isRead
                ? $this->markAsReadCounts($badges, 'task', $watchObject)
                : $this->markAsUnReadCounts($badges);
            $watchObject->save();
            return;
        }

        if (!empty($requestData['bucket_name'])) {
            $bucket = $watchObject->bucketDetails()
                ->where('bucket_name_current', $requestData['bucket_name'])
                ->first();

            if ($bucket) {
                $badges = $bucket->count_users_watched_notes ?? [];
                $bucket->count_users_watched_notes = $isRead
                    ? $this->markAsReadCounts($badges, 'bucket', $bucket)
                    : $this->markAsUnReadCounts($badges);
                $bucket->save();
            }
            return;
        }

        $badges = $watchObject->badges->count_users_watched_notes ?? [];
        $counts = $isRead
            ? $this->markAsReadCounts($badges, 'balance', $watchObject)
            : $this->markAsUnReadCounts($badges);
        $watchObject->badges()->update(['count_users_watched_notes' => $counts]);
    }

    /**
     * Reset read counts for user-watched notes.
     *
     * @param array $badges
     * @return array
     */
    private function markAsUnReadCounts(array $badges): array
    {
        $userId = Auth::id();
        if (!empty($badges[$userId])) {
            foreach ($badges[$userId] as &$value) {
                if (is_array($value) && isset($value['count'])) {
                    $value['count'] = 0;
                    $value['updated_at'] = Carbon::now()->toDateTimeString();
                }
            }
        }
        return $badges;
    }

    /**
     * Update read counts for user-watched notes based on type.
     *
     * @param array $badges
     * @param string $type
     * @param mixed $watchObject
     * @return array
     */
    private function markAsReadCounts(array $badges, string $type, $watchObject): array
    {
        $userId = Auth::id();
        if ($userId === null) {
            return $badges;
        }

        $now = Carbon::now()->toDateTimeString();
        switch ($type) {
            case 'task':
                if(isset($badges['all']) && isset($badges['all']['count']) ) {
                    $count = $badges['all']['count'];
                } else {
                    $count = Note::where([
                        ['notable_id', $watchObject->id],
                        ['notable_type', 'App\\Models\\Task'],
                    ])->count();
                }
                $badges[$userId]['Task Notes'] = [
                    'count' => $count,
                    'updated_at' => $now,
                ];
                break;

            case 'bucket':
                $count = BucketNotes::where([
                        ['balance_id', $watchObject->balance_id],
                        ['bucket_name_current', $watchObject->bucket_name_current]
                    ])->count();
                $badges[$userId]['Bucket Notes'] = [
                    'count' => $count,
                    'updated_at' => $now,
                ];
                break;

            case 'balance':
                $balanceId = $watchObject->id;
                $watchObjectBadges = $watchObject->badges;

                $dataRelayNotes = CompanyService::isDataRelayCompany(Company::companyId()->external_id);
                if($dataRelayNotes) {
                    $emrNotesCount = DataRelayNotes::where('balance_id', $balanceId)->count();
                }else{
                    $emrNotesCount = NoteEMR::where('balance_id', $balanceId)->count();
                }

                $taskNotesCount = DB::table('tasks')
                    ->join('notes', 'tasks.id', '=', 'notes.notable_id')
                    ->where('tasks.balance_id', $balanceId)
                    ->where('notes.notable_type', 'App\\Models\\Task')
                    ->where('notes.user_id', $userId)
                    ->whereNull('notes.deleted_at')
                    ->count();

                $balanceNotesCount = Note::where([
                        ['notable_id', $balanceId],
                        ['notable_type', 'App\\Models\\Balance'],
                        ['user_id', $userId]
                    ])->count();

                $badges[$userId]['EMR Notes'] = [
                    'count' => $emrNotesCount,
                    'updated_at' => $now,
                ];
                $badges[$userId]['Task Notes'] = [
                    'count' => $taskNotesCount,
                    'updated_at' => $now,
                ];
                $badges[$userId]['Balance Notes'] = [
                    'count' => $balanceNotesCount,
                    'updated_at' => $now,
                ];
                $this->updateBalanceBadgesTotalCount($watchObject, $watchObjectBadges, $balanceId, $dataRelayNotes);
                break;
                default:
                    throw new \InvalidArgumentException("Invalid type: $type");
        }
        return $badges;
    }

    private function updateBalanceBadgesTotalCount($watchObject, $watchObjectBadges, $balanceId, $dataRelayNotes)
    {
        $balanceNotesCount = Note::where([
            ['notable_id', $balanceId],
            ['notable_type', 'App\\Models\\Balance'],
        ])->count();

        if($dataRelayNotes) {
            $emrNotesCount = DataRelayNotes::where('balance_id', $balanceId)->count();
        } else {
            $emrNotesCount = NoteEMR::where('balance_id', $balanceId)->count();
        }

        $watchObject->count_emr_notes = $emrNotesCount;
        $watchObject->save();

        $watchObjectBadges->count_balance_notes = $balanceNotesCount;
        $watchObjectBadges->count_task_notes = DB::table('tasks')
            ->join('notes', 'tasks.id', '=', 'notes.notable_id')
            ->where('tasks.balance_id', $balanceId)
            ->where('notes.notable_type', 'App\\Models\\Task')
            ->whereNull('notes.deleted_at')
            ->count();
        $watchObjectBadges->save();
    }
}
