<?php

namespace App\Http\Controllers\API;
use App\Models\Note;
use App\Models\Balance;
use App\Models\Task;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Note\NoteUpdateRequest;
use App\Http\Requests\Note\NoteDeleteRequest;
use App\ARP\Note\Services\NoteService;
use Illuminate\Support\Facades\Gate;
/**
 * Class NoteController
 *
 * @group Note management
 *
 * @package App\Http\Controllers\API
 */
class NoteController extends Controller
{
    /**
     * @var NoteService
     */
    protected $noteService;

    /**
     * NoteController constructor.
     * @param NoteService $noteService
     */
    public function __construct(NoteService $noteService)
    {
        $this->noteService = $noteService;
    }
//    /**
//     * Display a listing of the resource.
//     *
//     * @return \Illuminate\Http\Response
//     */
//    public function index()
//    {
//        //
//    }
//
//    /**
//     * Store a newly created resource in storage.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @return \Illuminate\Http\Response
//     */
//    public function store(Request $request)
//    {
//        //
//    }
//
//    /**
//     * Display the specified resource.
//     *
//     * @param  \App\Note  $note
//     * @return \Illuminate\Http\Response
//     */
//    public function show(Note $note)
//    {
//        //
//    }

    /**
     * Update the specified resource in storage.
     *
     *@urlParam message required The message for the note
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
     * @param NoteUpdateRequest $request
     * @param Note $note
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(NoteUpdateRequest $request, Note $note)
    {
        $this->noteService->updateNote($note, $request->all());
        return response()->json(['message' => __('success.data_updated', ['name' => 'note'])], 200);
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
     * @param Note $note
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Note $note)
    {
        $response = Gate::inspect('delete', $note);
        if ($response->allowed()) {
            $this->noteService->destroyNote($note);
            return response()->json(['message' => __('success.data_deleted', ['name' => 'note']), 'success' => true], 200);
        }
        return response()->json(['message' => $response->message()], $response->code());
    }
    /**
     * Mark the user notes as unread for the balance | buckets.
     *
     * @param Balance $balance
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateNotesStatus($id, Request $request)
    {
        $validatedData = $request->validate([
            'bucket_name' => 'nullable|string',
            'type' => 'nullable|string',
            'action' => 'required|in:mark_as_read,mark_as_unread',
        ]);
        if($request->type && $request->type == 'task') {
            $watchObject = Task::where('id', $id)->first();
        }else {
            $watchObject = Balance::withTrashed()->where('id', $id)->first();
        }

        if($watchObject === null){
            $type = $request->type ? $request->type : 'balance';
            return response()->json(['message' => "Provided {$type} not found"], 404);
        }

        $response = Gate::inspect('view', $watchObject);

        if (!$response->allowed()) {
            return response()->json(['message' => $response->message()], $response->code());
        }

        $this->noteService->updateNotesStatus($watchObject, $validatedData);

        return response()->json(['message' => 'Data updated successfully'], 200);
    }

}
