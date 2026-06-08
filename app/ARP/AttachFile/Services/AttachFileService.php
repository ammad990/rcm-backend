<?php

namespace App\ARP\AttachFile\Services;

use Auth;
use App\Models\AttachFile;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use App\ARP\AttachFile\Repositories\AttachFileRepository;
use App\Models\Task;
use App\Models\TestWorkflowFiles;
use App\Models\Balance;
class AttachFileService
{
    private $attachFileRepository;

    public function __construct(AttachFileRepository $attachFileRepository)
    {
        $this->attachFileRepository = $attachFileRepository;
    }

    public function attachFile($folder, $notable, $request): int
    {
        $disk = 's3';
        $file = $request->file('file');
        $url = $file->store($folder.$file->getClientOriginalName(), $disk);
        $bucketName = $request->get('bucket_name');
        $bucketDate = $request->get('bucket_date');

        $attachFileObject = [
            'notable_balance' => $notable ? $notable->{$bucketName} : null,
            'notable_bucket' => $bucketName,
            'notable_bucket_current' => $bucketName,
            'notable_date' => Carbon::parse($bucketDate) ?: $this->findDateFromBucketName($bucketName),
            'user_id' => Arr::has($request->all(),'user_id') ? $request->get('user_id') : Auth::user()->id,
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType(),
            'url' => $url
        ];

        $id = $request->get('id');
        if ($notable) {
            if ($id) {
                $attachFile = $notable->attachFiles()->find($id);
                if (!$attachFileObject['notable_balance']) {
                    $attachFileObject['notable_balance'] = $attachFile->notable_balance;
                }
                if ((!$attachFileObject['notable_bucket']) || ($attachFileObject['notable_bucket'] === 'null')) {
                    $attachFileObject['notable_bucket'] = $attachFile->notable_bucket;
                }
                Storage::disk($disk)->delete($attachFile->url);
                $attachFile->update($attachFileObject);
            }
            else {
                $attachFile = $notable->attachFiles()->create($attachFileObject);
            }
        } else {
            if ($id) {
                $attachFile = AttachFile::find($id);
                Storage::disk($disk)->delete($attachFile->url);
                $attachFile->update($attachFileObject);
            }
            else {
                $attachFile = new AttachFile($attachFileObject);
                $attachFile->save();
            }
        }

        return $attachFile->id;
    }

    private function findDateFromBucketName($bucket_name)
    {
        $date = Carbon::now()->firstOfMonth();
        $subDays = preg_replace('/[^0-9]/', '', $bucket_name) ?: 1;

        return $date->subMonths($subDays / 30);
    }

    public static function getBucketNotes(&$bucketInfo, $balance, $request, $search)
    {
        $attach_files = $balance->attachFiles()->withTrashed();
        if (Arr::has($request, 'bucket_name')) {
            $attach_files = $attach_files->where([
                'notable_bucket_current' => $request['bucket_name']
            ]);
        } else {
            $attach_files = $attach_files->whereNotNull('notable_balance');
        }

        if ($search) {
            $chars = array("&", ",", "~", "!", "$", "'");
            $string_string = str_replace($chars, "", $search);
            $attach_files->select('users.id', 'users.first_name', 'users.last_name', 'attach_files.*')
                ->join('users', 'users.id', '=', 'attach_files.user_id')
                ->where(function ($notes) use ($string_string) {
                    $notes->where('file_name', 'like', '%' . $string_string . '%')
                        ->orWhere('notable_balance', 'like', '%' . $string_string . '%')
                        ->orWhere('users.first_name', 'like', '%' . $string_string . '%')
                        ->orWhere('users.last_name', 'like', '%' . $string_string . '%')
                        ->orWhere('notable_bucket', 'like', '%' . $string_string . '%')
                        ->orWhereRaw("CONCAT(DATE_FORMAT(attach_files.notable_date, '%b'), ' ', DATE_FORMAT(attach_files.notable_date, '%y')) LIKE ?", ['%' . $string_string . '%']);
                })
                ->distinct()->get();
        } else {
            $attach_files->orderByDesc('created_at')->get();
        }

        $attach_files->each(function ($item) use ($bucketInfo, $balance) {
            $item->category = 'Attach File';
            $item->balance_id = $balance->id;
            $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
            $item->url = 'api/download-attach-file?url='.urlencode($item->url);
            $item->share_url = env('APP_CLIENT_URL').'/downloads?url='.urlencode($item->url);
            $item->type = 'bucket';
            $bucketInfo->push($item);
        });
    }

    public static function getBalanceNotes(&$bucketInfo, $balance, $request, $search)
    {
        $attach_files = $balance->attachFiles()->withTrashed()->whereNull('notable_balance');

        if ($search) {
            $chars = array("&", ",", "~", "!", "$", "'");
            $string_string = str_replace($chars, "", $search);
            $attach_files->select('users.id', 'users.first_name', 'users.last_name', 'attach_files.*')
                ->join('users', 'users.id', '=', 'attach_files.user_id')
                ->where(function ($notes) use ($string_string) {
                    $notes->where('file_name', 'like', '%' . $string_string . '%')
                        ->orWhere('users.first_name', 'like', '%' . $string_string . '%')
                        ->orWhere('users.last_name', 'like', '%' . $string_string . '%')
                        ->orWhereRaw("CONCAT(DATE_FORMAT(attach_files.notable_date, '%b'), ' ', DATE_FORMAT(attach_files.notable_date, '%y')) LIKE ?", ['%' . $string_string . '%']);
                })
                ->distinct()->get();
        } else {
            $attach_files->orderByDesc('created_at')->get();
        }

        $attach_files->each(function ($item) use ($bucketInfo, $balance) {
            $item->category = 'Attach File';
            $item->balance_id = $balance->id;
            $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
            $item->url = 'api/download-attach-file?url='.urlencode($item->url);
            $item->share_url = env('APP_CLIENT_URL').'/downloads?url='.urlencode($item->url);
            $item->type = 'balance';
            $bucketInfo->push($item);
        });
    }

    public static function getTaskNotes(&$taskInfo, $task, $request, $search, $workflowId = null)
    {
        if($workflowId) {
            $attach_files = AttachFile::select('attach_files.*')
            ->join('tasks', 'attach_files.notable_id', '=', 'tasks.id')
            ->where('tasks.workflow_id', $workflowId)
            ->where('attach_files.notable_type', 'App\Models\Task')
            ->withTrashed();
        } else {
            $attach_files = $task->attachFiles()->withTrashed();
        }

        if ($search) {
            $chars = array("&", ",", "~", "!", "$", "'");
            $string_string = str_replace($chars, "", $search);
            $attach_files->select('users.id', 'users.first_name', 'users.last_name', 'attach_files.*')
                ->join('users', 'users.id', '=', 'attach_files.user_id')
                ->where(function ($notes) use ($string_string) {
                    $notes->where('file_name', 'like', '%' . $string_string . '%')
                        ->orWhere('users.first_name', 'like', '%' . $string_string . '%')
                        ->orWhere('users.last_name', 'like', '%' . $string_string . '%')
                        ->orWhereRaw("CONCAT(DATE_FORMAT(attach_files.notable_date, '%b'), ' ', DATE_FORMAT(attach_files.notable_date, '%y')) LIKE ?", ['%' . $string_string . '%']);
                })
                ->distinct()->get();
        } else {
            $attach_files->orderByDesc('created_at')->get();
        }

        $attach_files->each(function ($item) use ($taskInfo, $task) {
            $item->category = 'Attach File';
            $item->task_id = $task->id;
            $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
            $item->url = 'api/download-attach-file?url='.urlencode($item->url);
            $item->share_url = env('APP_CLIENT_URL').'/downloads?url='.urlencode($item->url);
            $item->type = 'task';
            $taskInfo->push($item);
        });
    }

    public function getAttachFiles($filters = [])
    {
        $attachFiles = collect();
        $attach_files = $this->attachFileRepository->fetchAllTempAttachFiles($filters);
        $attach_files->each(function ($item) use ($attachFiles) {
            $item->category = 'Attach File';
            $item->created_by = $item->user_id ? $item->user->first_name . ' ' . $item->user->last_name : NULL;
            $item->url = 'api/download-attach-file?url='.urlencode($item->url);
            $item->share_url = env('APP_CLIENT_URL').'/downloads?url='.urlencode($item->url);
            $item->type = 'task';
            $attachFiles->push($item);
        });
        return $attachFiles->sortByDesc(function($item){
            return strtotime($item->created_at);
        });
    }

    public function attachTempToTask($task)
    {
        $attachFiles = $this->attachFileRepository->fetchAllTempAttachFiles();
        $task->attachFiles()->saveMany($attachFiles);
    }

    public function cleanAttachFiles($filters = [])
    {
        $this->attachFileRepository->cleanAllTempAttachFiles($filters);
    }
    /**
     * Attach a file to a test workflow.
     *
     * @param string $folder
     * @param Request $request
     * @param string $filename
     * @return int|false
     */
    public function attachTestWorkflowFile($folder, $request, $filename) {
        $disk = 's3';
        $file = $request->file('file');
        try {
            $url = $file->store($folder.$filename, $disk);
        }catch (\Exception $e) {
            return false;
        }
        $attachFileObject = [
            'user_id' => Auth::user()->id,
            'company_id' => Auth::user()->company_id,
            'report_id' =>$request->reportId,
            'file_name' => $filename,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType(),
            'url' => $url
        ];
        $attachFile = TestWorkflowFiles::create($attachFileObject);
        return $attachFile ? $attachFile->id : false;
    }
    /**
     * Attach a file Staff access.
     * AW-4700 (Staff having no facility can access any file)
     * TODO We will check these access when implements user access in refactor
     * @param object $AttachFile Modal
     * @return true|false
     */
    public function staffHasAccessToAttachment($attachFile): bool
      {
          if (!Auth::user()->isStaff()) {
              return true;
          }
          $notable = $attachFile->notable;
          if ($notable instanceof Balance) {
              return Auth::user()->facilities->contains($notable->facility_id);
          }
          if ($notable instanceof Task) {
              $label = $notable->association_label ?? null;
              $excludedLabels = ['Payer', 'Payer Type', 'Company', 'Employee'];

              if ($label && in_array($label, $excludedLabels)) {
                  return true; // Generic access allowed
              }
              //Records where resident_id is null for Facility
              if ($label === 'Facility') {
                $facilityId = $notable->facility_id ?? null;
              } else {
                $facilityId = $notable->resident->facility->id ?? null;
              }
              return Auth::user()->facilities->contains($facilityId);
          }

          return false;
      }
}
