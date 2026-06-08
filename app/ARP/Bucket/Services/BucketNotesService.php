<?php

namespace App\ARP\Bucket\Services;


use App\Models\BucketNotes;
use App\Models\Balance;
use App\Models\BucketDetail;

use App\ARP\Note\Services\MentionNoteService;

//by atul

use App\Traits\BadgeTrait;
use App\Traits\TableFilters;

use Auth;
use Carbon\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Arr;

class BucketNotesService
{
    use TableFilters, BadgeTrait;

    /**
     * @var BucketService
     */
    private $bucketService;

    /**
     * BucketNotesService constructor.
     * @param \App\ARP\Bucket\Services\BucketService $bucketService
     */
    public function __construct(BucketService $bucketService)
    {
        $this->bucketService = $bucketService;
    }

    /**
     * @param $balance
     * @param $request
     */
    public function createBucketNote(Balance $balance, $data)
    {
        try {
            $bucket_date = Carbon::parse($data['bucket_date'])->toDateString();
        } catch (\Exception $exception) {
            $bucket_date = $this->findDateFromBucketName($data['bucket_name']);
        }
        $note = $balance->bucketNotes()->create([
            'user_id' => Arr::has($data, 'user_id') ? $data['user_id'] : Auth::user()->id,
            'bucket_name' => $data['bucket_name'],
            'bucket_name_current' => $data['bucket_name'],
            'bucket_balance' => $balance->{$data['bucket_name']},
            'note' => $data['note'],
            'bucket_date' => $bucket_date,
            'task_id' => Arr::has($data, 'task_id') ? $data['task_id'] : null,
        ]);
        $bucket = $this->bucketService->saveBucketDetail($balance, $data);
        $badge = $this->updateBalanceBadgeField($balance, $bucket, 'Bucket Notes', $note);
        $bucket->update($badge->toArray());
        $mentionService = new MentionNoteService($note);
        return $note->id;
    }

    /***
     * This method will
     * @param $bucket_name
     * @return Carbon
     */
    private function findDateFromBucketName($bucket_name)
    {
        $date = Carbon::now()->firstOfMonth();
        $subDays = preg_replace('/[^0-9]/', '', $bucket_name) ?: 1;

        return $date->subMonths($subDays / 30);
    }

    public function updateBucketNote(BucketNotes $note, $data)
    {
        try {
            !Arr::has($data, 'note') ?: $note->note = $data['note'];
            $note->update($data);
            $mentionService = new MentionNoteService($note);
        } catch (Exception $e) {
            throw new HttpResponseException(response()
                ->json(['note' => __('error.server_error')], 500));
        }
    }

    /**
     * @param $balance
     * @param $request
     */
    public function bucketWatched(Balance $balance, $data)
    {
        $bucket = $this->bucketService->saveBucketDetail($balance, $data);
        $bucket->count_users_watched_notes = $this->updateBalanceBadgeUserField($bucket->count_users_watched_notes, 'Bucket Notes', $balance, $data);
        $bucket->save();
    }

    public function destroyBucketNote(BucketNotes $note)
    {
        try {
            if ($note->delete()) {

                $notes_count = BucketNotes::where(
                    [
                        ['user_id', '=', Auth::user()->id],
                        ['balance_id', '=', $note->balance_id],
                        ['bucket_name_current', '=', $note->bucket_name_current],
                        ['deleted_at', '=', NULL],
                    ]
                )->count();

                BucketDetail::where(
                    [
                        ['user_id', '=', Auth::user()->id],
                        ['balance_id', '=', $note->balance_id],
                        ['bucket_name_current', '=', $note->bucket_name_current],
                    ]
                )->update(array(
                    'count_bucket_notes' => $notes_count
                ));
            }
        } catch (Exception $e) {
            throw new HttpResponseException(response()
                ->json(['message' => __('error.server_error')], 500));
        }
    }
}
