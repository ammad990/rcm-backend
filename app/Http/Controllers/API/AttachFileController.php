<?php

namespace App\Http\Controllers\API;

use Auth;
use Gate;
use App\ARP\AttachFile\Services\AttachFileService;
use App\Models\AttachFile;
use App\Models\Balance;
use App\Models\Task;
use App\Models\User;
use App\Models\Company;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

use App\Http\Resources\AttachFile\AttachFile as AttachFileResource;

class AttachFileController extends Controller
{
  private $attachFileService;

  public function __construct(AttachFileService $attachFileService)
  {
    $this->attachFileService = $attachFileService;
  }

  public function attachFileBucket(Balance $balance, Request $request)
  {
    if (Arr::has($request->all(),'id')) {
        $this->validate($request, [
            'file' => 'required|max:20000'
        ]);
    } else {
        $this->validate($request, [
            'bucket_name' => 'required',
            'file' => 'required|max:20000'
        ]);
    }
    $bucketName = $request->get('bucket_name');
    $user_id = Arr::has($request->all(),'user_id') ? $request->get('user_id') : Auth::user()->id;
    $user = User::find($user_id);
    $folder = 'bucket/'.$user->company->id.'/'.$balance->id.'/'.$bucketName.'/';
    $attach_file_id = $this->attachFileService->attachFile($folder, $balance, $request);
    if ($attach_file_id !== null) {
        Log::info("AR Aging - Bucket Detail - Attach File at bucket at {$user->company?->name} ({$user->ompany?->external_id}) by {$user->email}");
        return response()->json(['message' => __('success.data_created', ['name' => 'attach file']), 'attach_file_id' => $attach_file_id], 200);
    }
    return response()->json(['message' => __('success.data_created', ['name' => 'attach file'])], 200);
  }

  public function attachFileBalance(Balance $balance, Request $request)
  {
      $this->validate($request, [
          'file' => 'required|max:20000'
      ]);
      $user_id = Arr::has($request->all(),'user_id') ? $request->get('user_id') : Auth::user()->id;
      $user = User::find($user_id);
      $folder = 'balance/'.$user->company->id.'/'.$balance->id.'/';
      $attach_file_id = $this->attachFileService->attachFile($folder, $balance, $request);
      if ($attach_file_id !== null) {
          Log::info("AR Aging - Balance Detail - Attach File at balance at {$user->company?->name} ({$user->ompany?->external_id}) by {$user->email}");
          return response()->json(['message' => __('success.data_created', ['name' => 'attach file']), 'attach_file_id' => $attach_file_id], 200);
      }
      return response()->json(['message' => __('success.data_created', ['name' => 'attach file'])], 200);
  }

  public function attachFileTask(Task $task, Request $request)
  {
      $this->validate($request, [
          'file' => 'required|max:20000'
      ]);
      $user_id = Arr::has($request->all(),'user_id') ? $request->get('user_id') : Auth::user()->id;
      $user = User::find($user_id);
      $folder = 'task/'.$user->company->id.'/'.$task->id.'/';
      $attach_file_id = $this->attachFileService->attachFile($folder, $task, $request);
      if ($attach_file_id !== null) {
          return response()->json(['message' => __('success.data_created', ['name' => 'attach file']), 'attach_file_id' => $attach_file_id], 200);
      }
      return response()->json(['message' => __('success.data_created', ['name' => 'attach file'])], 200);
  }

  public function attachFileTemp(Request $request)
  {
      $this->validate($request, [
          'file' => 'required|max:20000'
      ]);
      $user_id = Arr::has($request->all(),'user_id') ? $request->get('user_id') : Auth::user()->id;
      $user = User::find($user_id);
      $folder = 'task/'.$user->company->id.'/temp/';
      $attach_file_id = $this->attachFileService->attachFile($folder, null, $request);
      if ($attach_file_id !== null) {
          return response()->json(['message' => __('success.data_created', ['name' => 'attach file']), 'attach_file_id' => $attach_file_id], 200);
      }
      return response()->json(['message' => __('success.data_created', ['name' => 'attach file'])], 200);
  }

  public function attachFileBucketDelete(AttachFile $attachFile, Request $request)
  {
    $disk = 's3';
    Storage::disk($disk)->delete($attachFile->url);
    AttachFile::destroy($attachFile->id);
  }
  public function downloadAttachFile(Request $request)
  {
      $disk = 's3';
      $urlParam = $request->get('url');
      $attachFile = AttachFile::where('url', 'like', $urlParam)->with('notable')->first();
      $isStaff = Auth::user()->isStaff();
      $hasAccess = $this->attachFileService->staffHasAccessToAttachment($attachFile);

      if ($isStaff && !$hasAccess) {
          return response()->json([
              'url' => '',
              'accessDenied' => 1,
              'fileName' => $attachFile->file_name
          ]);
      }

      $url = Storage::disk($disk)->temporaryUrl($urlParam, now()->addMinutes(10));

      return response()->json([
          'url' => $url,
          'accessDenied' => 0,
          'fileName' => $attachFile->file_name
      ]);
  }
  public function getTask(Request $request)
  {
    $response = Gate::inspect('getTask', AttachFile::class);
    if ($response->allowed()) {
        return AttachFileResource::collection($this->attachFileService->getAttachFiles($request->all()));
    } else {
        return response()->json(['message' => $response->message()], $response->code());
    }
  }

  public function cleanTask(Request $request)
  {
    $response = Gate::inspect('cleanTask', AttachFile::class);
    if ($response->allowed()) {
        $this->attachFileService->cleanAttachFiles($request->all());
        return response()->json(['message' => 'Success'], 200);
    } else {
        return response()->json(['message' => $response->message()], $response->code());
    }
  }
/**
   * Import a workflow file.
   *
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function workflowImportFile(Request $request)
  {
    $validator = Validator::make($request->all(), [
        'file' => 'required|file|mimes:csv,xlsx,xls|max:100'
    ],[
          'file.mimes' => 'The file format is incorrect.',
          'file.max' => 'The file size should not be greater than 100KB.',
    ]);
    if ($validator->fails()) {
      return response()->json(['message' => $validator->errors()->first()], 422);
    }
    $user = Auth::user();
    $company = Company::find($user->company_id);

    $file = $request->file('file');
    $fileOriginalName = $file->getClientOriginalName();

    // Extract the file code from the original name
    preg_match('/^\d+/', $fileOriginalName, $matches);
    $fileCode = $matches[0] ?? '';
    if ($company->external_id != $fileCode) {
        return response()->json(['message' => 'File is not valid for this company.'], 422);
    }
    $workflowService = APP('App\ARP\Workflow\Services\WorkflowBuilderService');
    if (!$workflowService->validateWorkflowFile($request)) {
        return response()->json(['message' => 'Invalid File.'], 500);
    }
    if ($workflowService->workflowFileExists($user->id, $user->company_id, $fileOriginalName)) {
        return response()->json(['message' => 'File already exists.'], 500);
    }
    try {
        $folder = "workflow_test_reports/{$user->company_id}/{$user->id}/";
        $filename = time() . '_' . $fileOriginalName;
        $attachFileId = $this->attachFileService->attachTestWorkflowFile($folder, $request, $filename);

        if ($attachFileId) {
            return response()->json([
                'message' => 'File Imported Successfully!',
                'attach_file_id' => $attachFileId
            ], 201);
        }
        return response()->json(['message' => 'Failed to attach file.'], 500);

    } catch (\Exception $e) {
        return response()->json(['message' => 'An unexpected error occurred.'], 500);
    }
  }
}
