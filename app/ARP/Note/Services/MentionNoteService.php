<?php
namespace App\ARP\Note\Services;

use App\ARP\Notification\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Task;
use App\Models\Balance;
use App\Models\BucketNotes;
use App\Notifications\MentionNoteNotification;
use Illuminate\Support\Facades\Storage;
use App\ARP\Image\Services\ImageService;
use App\Models\Resident;
use \Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class MentionNoteService
{
    private $notificationService;
    private $imageService;
    private $note;
    private $dom;

    public function __construct($note, $newNote = false)
    {
        $this->notificationService = app(NotificationService::class);
        $this->imageService = app(ImageService::class);
        $this->setNote($note, $newNote);
    }

    private function uploadImagesToStorageProvider()
    {
        $message = $this->imageService->resizeImagesInHtml($this->getNoteMessage($this->note));
        $base64Images = $this->imageService->extractBase64Images($message);
        $replacements = [];

        foreach ($base64Images as $image) {
            preg_match('/data:image\/(\w+);base64,/', $image, $matches);
            $extension = $matches[1];
            $imageData = base64_decode(explode(',', $image)[1]);
            $folder = $this->getStorageFolderForNotable($this->note);
            $fullPath = $folder.uniqid('', true).".".$extension ;
            Storage::disk('s3')->put($fullPath, $imageData);
            $replacements[] = Storage::disk('s3')->url($fullPath);
        }
        return $this->imageService->replaceImagesWithUrls($message, $replacements);
    }

    public function mention($user, $note)
    {
        $baseurl = config('app.client_url');
        $author = auth()->user();

        $this->notificationService->dispatchNotification($user);
        if ($note instanceof BucketNotes) {
            $user->notify(new MentionNoteNotification($author, $note, 'bucket_id', $baseurl.'/pages/ar-aging'));
        } else {
            if ($note->notable instanceof Task) {
                $user->notify(new MentionNoteNotification($author, $note, 'id', $baseurl.'/pages/inbox'));
            } elseif ($note->notable instanceof Balance) {
                $user->notify(new MentionNoteNotification($author, $note, 'balance_id', $baseurl.'/pages/ar-aging'));
            } elseif ($note->notable instanceof Resident){
                $user->notify(new MentionNoteNotification($author, $note, 'id', $baseurl.'/pages/residents'));
            }
        }
    }

    public function setNote($note, $newNote = false)
    {
        $this->note = $note;
        $message = $this->uploadImagesToStorageProvider();
        $this->setNoteMessage($note, $message);
        if($newNote){
            $note->created_at = now();
        }
        $note->save();

        $this->dom = new \DOMDocument();
        $message = $this->getNoteMessage($this->note);
        @$this->dom->loadHTML($message);
        $xpath = new \DomXpath($this->dom);
        foreach($xpath->query("//span[@class='mentionSpan']") as $row){
            $mentionedUser = substr($row->nodeValue, 1);
            $users = User::whereCompanyId(Auth::user()->company_id)->get();
            foreach ($users as $user) {
                $name = $user['first_name'].' '.$user['last_name'];
                if ($mentionedUser === $name) {
                    $this->mention($user, $note);
                }
            }
        }
    }

    public function getNoteMessage($note)
    {
        if ($note instanceof BucketNotes) {
            return $note->note;
        } else {
            return $note->message;
        }
    }

    public function setNoteMessage($note, $message)
    {
        if ($note instanceof BucketNotes) {
            $note->note = $message;
        } else {
            $note->message = $message;
        }
    }

    /**
     * Determines the base class of note's type.
     *
     * @param $note
     * @return string
     */
    public function getNoteType($note)
    {
        return class_basename(($note instanceof BucketNotes) ? $note : $note->notable_type);
     }

    /**
     * Determines the folder path for storing images based on the note type.
     *
     * @param $note
     * @return string
     */
    private function getStorageFolderForNotable($note): string
    {
        return sprintf(
            '%s/%d/%d/%s',
            $note instanceof BucketNotes ? 'bucket' : Str::snake($this->getNoteType($note)),
            Auth::user()->company->id,
            $note instanceof BucketNotes ? $this->note->balance_id : $this->note->model_id,
            $note instanceof BucketNotes ? sprintf('%s/', $this->note->bucket_name_current) : ''
        );
    }
}
