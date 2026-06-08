<?php

namespace App\ARP\Notification\Repositories;

interface NotificationRepository
{
    public function countNotifications($filter = []);
    public function updateNotifications($filter = []);
    public function readNotifications($filter = []);
    public function getNotificationAt();
    public function applyGlobalFiltering($builder, $isCounting, $messageField);
    public function applyMentionFiltering($builder, $isCounting, $messageField, $filter = []);
    public function fetchTaskNoteNotifications($filter = [], $isCounting = false);
    public function fetchBalanceNoteNotifications($filter = [], $isCounting = false);
    public function fetchBucketNoteNotifications($filter = [], $isCounting = false);
    public function fetchResidentNoteNotifications($filter = [], $isCounting = false);
    public function fetchTaskMentionNotifications($filter = [], $isCounting = false);
}
