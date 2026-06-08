<?php

namespace App\ARP\AttachFile\Repositories;

interface AttachFileRepository
{
    public function fetchAllTempAttachFiles($filter = []);
    public function cleanAllTempAttachFiles($filter = []);
}
