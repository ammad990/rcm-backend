<?php

namespace App\Http\Controllers\API;

use App\ARP\Notification\Services\NotificationService;
use App\Http\Controllers\Controller;
use App\Models\BucketNotes;
use app\Models\Notification;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Note;

use App\Http\Resources\Notification\Notification as NotificationResource;
use App\Models\Task;
use Illuminate\Support\Arr;

class NotificationController extends Controller
{
  private $notificationService;

  public function __construct(NotificationService $notificationService)
  {
      $this->notificationService = $notificationService;
  }

  public function countNotifications(Request $request)
  {
      return response()->json(['count' => $this->notificationService->countNotifications($request->all())], 200);
  }

    public function updateNotifications(Request $request)
    {
        $this->notificationService->updateNotifications($request->all());
        return response()->json(['success' => 1], 200);
    }

  public function getNotifications(Request $request)
  {
    return NotificationResource::collection($this->notificationService->getNotifications($request->all()));
  }

  public function toggleNotification($currentNote, $read)
  {
      if ($currentNote) {
          $notification = ['user_id' => Auth::user()->id];
          if ($read) {
              $currentNote->notifications()->updateOrCreate($notification);
          } else {
              $currentNotification = $currentNote->notifications()->where('user_id', Auth::user()->id);
              if ($currentNotification) {
                  $currentNotification->delete();
              }
          }
      }
  }

  public function readNote($noteId)
  {
      $this->toggleNotification(Note::find($noteId), 1);
      return response()->json(['success' => 1], 200);
  }

  public function readBucketNote($noteId)
  {
      $this->toggleNotification(BucketNotes::find($noteId), 1);
      return response()->json(['success' => 1], 200);
  }

    public function unreadNote($noteId)
    {
        $this->toggleNotification(Note::find($noteId), 0);
        return response()->json(['success' => 1], 200);
    }

    public function unreadBucketNote($noteId)
    {
        $this->toggleNotification(BucketNotes::find($noteId), 0);
        return response()->json(['success' => 1], 200);
    }

    public function readNotifications(Request $request)
    {
        $this->notificationService->readNotifications($request->all());
        return response()->json(['success' => 1], 200);
    }

    public function readTaskMention($taskId)
    {
        $this->toggleNotification(Task::find($taskId), 1);
        return response()->json(['success' => 1], 200);
    }

    public function unreadTaskMention($taskId)
    {
        $this->toggleNotification(Task::find($taskId), 0);
        return response()->json(['success' => 1], 200);
    }
}
