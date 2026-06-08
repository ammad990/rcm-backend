<?php

namespace App\ARP\Notification\Services;
use App\ARP\Notification\Repositories\NotificationRepository;
use App\Models\User;
use Auth;
use App\Events\NotificationsCountUpdated;

class NotificationService
{
    private $notificationRepository;

    public function __construct(NotificationRepository $notificationRepository)
    {
        $this->notificationRepository = $notificationRepository;
    }

    public function countNotifications($filters = [])
    {
        return $this->notificationRepository->countNotifications($filters);
    }

    public function updateNotifications($filters = [])
    {
        return $this->notificationRepository->updateNotifications($filters);
    }

    public function readNotifications($filters = [])
    {
        $notifications = $this->getNotifications($filters);
        $notifications->each(function ($notification) {
            $notification->notifications()->updateOrCreate(['user_id' => Auth::user()->id]);
        });
    }

    public function getNotifications($filters = [])
    {
        $notifications = collect();
        $taskNoteNotifications = $this->notificationRepository->fetchTaskNoteNotifications($filters);
        $taskNoteNotifications->each(function ($item) use ($notifications) {
            $item->message = $this->sanitizeNote($item->message);
            $item->category = 'Task Note';
            $notifications->push($item);
        });
        $balanceNoteNotifications = $this->notificationRepository->fetchBalanceNoteNotifications($filters);
        $balanceNoteNotifications->each(function ($item) use ($notifications) {
            $item->message = $this->sanitizeNote($item->message);
            $item->category = 'Balance Note';
            $notifications->push($item);
        });
        $bucketNoteNotifications = $this->notificationRepository->fetchBucketNoteNotifications($filters);
        $bucketNoteNotifications->each(function ($item) use ($notifications) {
            $item->category = 'Bucket Note';
            $item->note = $this->sanitizeNote($item->note);
            $notifications->push($item);
        });
        $residentNoteNotifications = $this->notificationRepository->fetchResidentNoteNotifications($filters);
        $residentNoteNotifications->each(function ($item) use ($notifications) {
            $item->message = $this->sanitizeNote($item->message);
            $item->category = 'Resident Note';
            $notifications->push($item);
        });
        $taskMentionNotifications = $this->notificationRepository->fetchTaskMentionNotifications($filters);
        $taskMentionNotifications->each(function ($item) use ($notifications) {
            $item->message = $this->sanitizeNote($item->description);
            $item->category = 'Task Mention';
            $notifications->push($item);
        });

        return $notifications->sortByDesc(function($item){
            return strtotime($item->updated_at);
        });
    }

    public function sanitizeNote($note) {
        return str_replace("<p></p>", "", $note);
    }

    public function dispatchNotification($user)
    {
        NotificationsCountUpdated::dispatch($user);
    }
}
