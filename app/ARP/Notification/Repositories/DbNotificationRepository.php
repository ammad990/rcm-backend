<?php

namespace App\ARP\Notification\Repositories;

use App\Models\Balance;
use App\Models\BucketNotes;
use App\Models\Resident;
use Auth;
use Carbon\Carbon;

use App\ARP\DbRepository;
use App\Helpers\ARPCache;
use App\Models\Note;
use App\Models\Task;
use App\Traits\TableFilters;

class DbNotificationRepository extends DbRepository implements NotificationRepository
{
    use TableFilters;
    protected $model;

    public function __construct(Note $model)
    {
        parent::__construct($model);
    }

    public function countNotifications($filter = [])
    {
        $allFilters = [
            'mentioned' => 1,
            'mentioning' => 0,
            'all' => 0,
            'unread' => 1,
            'read' => 0,
        ];
        $total = $this->fetchTaskNoteNotifications($allFilters, true);
        $total += $this->fetchBalanceNoteNotifications($allFilters, true);
        $total += $this->fetchBucketNoteNotifications($allFilters, true);
        $total += $this->fetchResidentNoteNotifications($allFilters, true);
        return $total;
    }

    public function readNotifications($filter = [])
    {
        $this->fetchTaskNoteNotifications($filter, false, true);
        $this->fetchBalanceNoteNotifications($filter, true, true);
        $this->fetchBucketNoteNotifications($filter, true, true);
        $this->fetchResidentNoteNotifications($filter, true, true);
        return 1;
    }

    public function updateNotifications($filter = [])
    {
        $user = Auth::user();
        $user->notification_at = Carbon::now();
        $user->save();
        ARPCache::forget('user:' . $user->id);
    }

    public function getNotificationAt()
    {
        $notificationAt = Auth::user()->notification_at;
        if (!$notificationAt) $notificationAt = 0;
        return $notificationAt;
    }

    public function applyGlobalFiltering($builder, $isCounting, $messageField, $filter = [])
    {
        $builder = $this->searchByFullText($builder, $messageField, '%mentionSpan%');
        if ($isCounting) $builder = $builder->where('updated_at', '>', $this->getNotificationAt());
        if ($filter['read'] && !$filter['unread']) {
            $builder->whereHas('notifications', function ($query) {
                $query->where('user_id', Auth::user()->id);
            });
        } elseif (!$filter['read'] && $filter['unread']) {
            $builder->whereDoesnthave('notifications', function ($query) {
                $query->where('user_id', Auth::user()->id);
            });
        } elseif (!$filter['read'] && !$filter['unread']) {
            $builder->where('user_id', -1);
        }
        $builder = $builder->with([
            'user' => function ($query) {
                $query->select('id', 'first_name', 'last_name');
            }
        ]);
        $builder = $builder->orderBy('updated_at', 'DESC')->take(100);
        return $builder;
    }

    public function applyMentionFiltering($builder, $isCounting, $messageField, $filter = [])
    {
        $mentionedBuilder = clone $builder;
        $mentionedBuilder = $mentionedBuilder->where(function ($group) use ($isCounting, $messageField, $filter) {
            if ($filter['mentioned'] || $isCounting) {
                $group->where(function ($q) use ($messageField) {
                    $q->whereHas('user', function ($query) {
                        $query->where('company_id', Auth::user()->company_id);
                    });
                    $q = $this->searchByFullText($q, $messageField, '%@' . Auth::user()['first_name'] . ' ' . Auth::user()['last_name'] . '%');
                });
            } else {
                $group->where('user_id', -1);
            }
        });
        $mentionedBuilder = $this->applyGlobalFiltering($mentionedBuilder, $isCounting, $messageField, $filter);

        $mentioningBuilder = clone $builder;
        $mentioningBuilder = $mentioningBuilder->where(function ($group) use ($isCounting, $filter) {
            if ($filter['mentioning'] || $isCounting) {
                $group->where('user_id', Auth::user()->id);
            } else {
                $group->where('user_id', -1);
            }
        });
        $mentioningBuilder = $this->applyGlobalFiltering($mentioningBuilder, $isCounting, $messageField, $filter);

        $allBuilder = clone $builder;
        $allBuilder = $allBuilder->where(function ($group) use ($isCounting, $messageField, $filter) {
            if ($filter['all'] && !$isCounting) {
                $group = $this->searchByFullText($group, $messageField, '%@' . Auth::user()['first_name'] . ' ' . Auth::user()['last_name'] . '%', 0);
                $group->where('user_id', '!=', Auth::user()->id);
                $group->whereHas('user', function ($query) {
                    $query->where('company_id', Auth::user()->company_id);
                });
            } else {
                $group->where('user_id', -1);
            }
        });
        $allBuilder = $this->applyGlobalFiltering($allBuilder, $isCounting, $messageField, $filter);

        $unionBuilder = $mentionedBuilder->union($mentioningBuilder)->union($allBuilder);
        if ($isCounting) return $unionBuilder->count();
        return $unionBuilder->get();
    }

    public function fetchTaskNoteNotifications($filter = [], $isCounting = false)
    {
        $noteBuilder = Note::whereHasMorph('notable', [Task::class]);
        return $this->applyMentionFiltering($noteBuilder, $isCounting, 'message', $filter);
    }

    public function fetchBalanceNoteNotifications($filter = [], $isCounting = false)
    {
        $noteBuilder = Note::whereHasMorph('notable', [Balance::class]);
        return $this->applyMentionFiltering($noteBuilder, $isCounting, 'message', $filter);
    }

    public function fetchBucketNoteNotifications($filter = [], $isCounting = false)
    {
        $noteBuilder = BucketNotes::query();
        return $this->applyMentionFiltering($noteBuilder, $isCounting, 'note', $filter);
    }

    public function fetchResidentNoteNotifications($filter = [], $isCounting = false)
    {
        $noteBuilder = Note::whereHasMorph('notable', [Resident::class]);
        return $this->applyMentionFiltering($noteBuilder, $isCounting, 'message', $filter);
    }

    public function fetchTaskMentionNotifications($filter = [], $isCounting = false)
    {
        $noteBuilder = Task::whereIsNotifiable(true)->select('id', 'description', 'user_id', 'created_at', 'updated_at', 'deleted_at');
        return $this->applyMentionFiltering($noteBuilder, $isCounting, 'description', $filter);
    }
}
