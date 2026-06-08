<?php

namespace App\ARP\AttachFile\Repositories;

use Auth;

use App\ARP\DbRepository;
use App\Models\AttachFile;

class DbAttachFileRepository extends DbRepository implements AttachFileRepository
{
    protected $model;

    public function __construct(AttachFile $model)
    {
        parent::__construct($model);
    }

    public function fetchAllTempAttachFiles($filter = [])
    {
        return AttachFile::where('user_id', Auth::user()->id)
                            ->whereNull('notable_type')
                            ->get();
    }

    public function cleanAllTempAttachFiles($filter = [])
    {
        return AttachFile::where('user_id', Auth::user()->id)
                            ->whereNull('notable_type')
                            ->delete();
    }
}
