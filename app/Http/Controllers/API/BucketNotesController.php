<?php

namespace App\Http\Controllers\API;

use App\Models\Balance;
use App\Models\BucketNotes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Balance\Bucket\Notes\NoteStoreRequest;
use App\Http\Requests\Balance\Bucket\Notes\NoteWatchedRequest;
use App\Http\Requests\Balance\Bucket\Notes\NoteUpdateRequest;
use App\Http\Requests\Balance\Bucket\Notes\NoteDeleteRequest;
use Arr;
use Illuminate\Http\Request;
use App\ARP\Bucket\Services\BucketNotesService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
/**
 * Class BucketNotesController
 *
 * @group Bucket Note management
 *
 * @package App\Http\Controllers\API
 */
class BucketNotesController extends Controller
{
    /**
     * @var BucketNotesService
     */
    protected $bucketNotesService;

    /**
     * BucketNotesController constructor.
     * @param BucketNotesService $bucketNotesService
     */
    public function __construct(BucketNotesService $bucketNotesService)
    {
        $this->bucketNotesService = $bucketNotesService;
    }

    /**
     * Create Note for bucket of balance
     *
     * @bodyParam bucket_name string The bucket name of balance. Allowed values: bucket_30, bucket_60, bucket_90, bucket_120, bucket_150, bucket_180, bucket_210, bucket_240, bucket_270, bucket_300, bucket_330, bucket_360
     * @bodyParam note string The note for bucket of balance.
     *
     * @response {
     *      "note": "The note for bucket successfully created!"
     * }
     *
     * @param Balance $balance
     * @param NoteStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Balance $balance, NoteStoreRequest $request)
    {
        if(!$request->has('note') || $request->note == null) $request->merge(['note' => ' ']);
        $note_id = $this->bucketNotesService->createBucketNote($balance, $request->all());
        $user = auth()->user();
        Log::info("AR Aging - Bucket - Bucket Note created at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}", ['balance_id' => $balance->id, 'bucket_name' => $request->bucket_name]);
        if ($note_id !== null) {
            return response()->json(['message' => __('success.data_created', ['name' => 'note for bucket']), 'note_id' => $note_id], 200);
        }
        return response()->json(['message' => __('success.data_created', ['name' => 'note for bucket'])], 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @urlParam note required The message for the note
     *
     * @response {
     *   "message": "Note successfully updated!"
     * }
     * @response  403 {
     *  "message": "You do not have permissions for this action"
     * }
     * @response  500 {
     *  "message": "Server error. Try to repeat your action"
     * }
     *
     * @param BucketNotes $bucketNote
     * @param NoteUpdateRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(BucketNotes $bucketNote, NoteUpdateRequest $request)
    {
        $this->bucketNotesService->updateBucketNote($bucketNote, $request->all());
        $user = auth()->user();
        Log::info("AR Aging - Bucket - Bucket note modified at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}", ['balance_id' => $bucketNote->balance_id, 'bucket_name' => $bucketNote->bucket_name_current]);
        return response()->json(['message' => __('success.data_updated', ['name' => 'note'])], 200);
    }

    /**
     * Mark the user watched notes for the balance bucket
     *
     * @urlParam bucket_name The bucket name of the balance. Allowed values: bucket_30, bucket_60, bucket_90, bucket_120, bucket_150, bucket_180, bucket_210, bucket_240, bucket_270, bucket_300, bucket_330, bucket_360
     *
     * @response {
     * }
     *
     * @param Balance $balance
     * @param NoteWatchedRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function watched(Balance $balance, NoteWatchedRequest $request)
    {
        $this->bucketNotesService->bucketWatched($balance, $request->all());
        $query = BucketNotes::select(
            'bucket_notes.id',
            'bucket_notes.note',
            DB::raw("bucket_notes.created_at as created_date"),
            'users.first_name',
            'users.last_name'
        )
        ->where('balance_id', $balance->id)
        ->where('bucket_name_current', $request->bucket_name)
        ->join('users', 'users.id', '=', 'bucket_notes.user_id')
        ->orderBy('bucket_notes.created_at', 'desc');
        $notes = $query->get()->map(function ($note) {
            return [
                'created_date' => Carbon::parse($note['created_date']),
                'first_name' => $note['first_name'],
                'id' => $note['id'],
                'last_name' => $note['last_name'],
                'note' => $note['note'],
            ];
        });
        return response()->json(['bucketNote'=>$notes, 'notesCount'=>count($notes)], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @response {
     *   "message": "Note successfully deleted!"
     * }
     * @response  403 {
     *  "message": "You do not have permissions for this action"
     * }
     * @response  500 {
     *  "message": "Server error. Try to repeat your action"
     * }
     *
     * @param BucketNotes $bucketNote
     * @param NoteDeleteRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(BucketNotes $bucketNote, NoteDeleteRequest $request)
    {
        $this->bucketNotesService->destroyBucketNote($bucketNote);
        $user = auth()->user();
        Log::warning("AR Aging - Bucket - Bucket Note Delete from {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return response()->json(['message' => __('success.data_deleted', ['name' => 'note'])], 200);
    }
}
