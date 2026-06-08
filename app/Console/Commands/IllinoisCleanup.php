<?php

namespace App\Console\Commands;

use App\ARP\Import\Services\Imports\AbstractImport;
use App\ARP\Resident\Repositories\DbResidentRepository;
use App\ARP\Facility\Repositories\DbFacilityRepository;
use App\ARP\Workflow\Services\WorkflowService;
use App\Models\Company;
use App\Models\WorkflowTemplate;
use App\Models\TaskTemplate;
use App\Models\Workflow;
use App\Models\Task;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Note;
use Illuminate\Support\Arr;
use Auth;
class IllinoisCleanup extends Command
{
    const COMPANY_EXTERNAL_ID    = 36;
    const WORKFLOW_TEMPLATE_CODE = 516;//Illinois Admission
    public $templateId;
    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'fix:IllinoisCleanup';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'This will fix the tasks for Illinois';


   /**
    * Create a new command instance.
    *
    * @return void
    */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        AbstractImport::authSystem();
        $workflowTemplate = WorkflowTemplate::where('code', self::WORKFLOW_TEMPLATE_CODE)->first();
        $this->templateId = $workflowTemplate->id;
       $workflows = Workflow::where('workflow_template_id', $workflowTemplate->id)
       ->groupBy('resident_id')->get();
       
        foreach($workflows as $workflow) {            
            $newWorkflows = $this->getLatestWorkflows($workflow->resident_id, false);
            if($newWorkflows->count()) {
                foreach($newWorkflows as $new) {
                    $date = $this->checkStringAndExtractDate($new->description);
                    $searchWorkflows = $this->getOldWorkflows($new->resident_id, $date);
                    $statusArray = [];
                     foreach($searchWorkflows as $wf){
                        $task = Task::where('workflow_id', $wf->id)->first();
                            if($task) {
                                $statusArray[] = [
                                    'id' => $task->id,
                                    'status'=>$task->status,
                                    'date'=>$task->created_at->format('m/d/Y'),
                                    'badge'=>$task->badge
                                ];
                            $task->update(['state' => 0]);
                            usort($statusArray, function($a, $b) {
                                $dateA = Carbon::createFromFormat('m/d/Y', $a['date']);
                                $dateB = Carbon::createFromFormat('m/d/Y', $b['date']);
                                return $dateA->lessThan($dateB) ? 1 : -1;
                            });
                            $task = Task::where('workflow_id', $new->id)->first();
                            if($task) {
                                $status = $statusArray[0]['status'];
                                $task->update(
                                    [
                                        'status' => $status,
                                    ]);
                                $this->getNotes($statusArray, $task);
                            }                        
                        }
                    }
                }
            }
            $workflows = $this->getLatestWorkflows($workflow->resident_id, true);
            foreach($workflows as $new) {
                $date = $this->checkStringAndExtractDate($new->description);
                $searchWorkflows = $this->getOldWorkflows($new->resident_id, $date);
                 foreach($searchWorkflows as $wf){
                    $task = Task::where('workflow_id', $wf->id)->first();
                    if($task) {
                        $task->update(['state' => 0]);
                    }
                }
            }
        }   
    }

    public function getNotes($taskObj, $updatedTask) {
        foreach($taskObj as $obj) {
            $taskId = $obj['id'];
            $notes = Note::where('notable_id', $taskId)
                ->where('notable_type', 'like', '%Task%')->get();
            if($notes->count()) {
                foreach($notes as $note) {
                    $duplicate = $this->checkDuplicateNote($note->message, $note->user_id, $updatedTask->id);
                    if(!$duplicate){
                        $newNote = $note->replicate();
                         $newNote->notable_id = $updatedTask->id;
                         $newNote->created_at = $note->created_at;
                         $newNote->updated_at = $note->updated_at;
                         $newNote->save();
                         $this->getNoteCounts($updatedTask, $newNote);
                    }
                }
            }
        }
    }
    public function getLatestWorkflows($residentId, $payer = false){
        $workflows =  Workflow::where('resident_id', $residentId)
        ->where('workflow_template_id',$this->templateId);
        if($payer) {
            $workflows->where('description', 'like', '%Payer%');
        }else {
           $workflows->where('description', 'not like', '%Payer%');
        }
        return $workflows->get();
    }
    public function getOldWorkflows($residentId, $date = null){
        $workflows =  Workflow::where('resident_id', $residentId)
        ->where('workflow_template_id',$this->templateId);
        if($date) {
            $workflows->where('description', 'like', '%' . $date . '%');
        }
        $workflows->where('description', 'like', '%Payer%');
        return $workflows->get();
    }

    public function checkStringAndExtractDate($string)
    {
        preg_match('/\d{2}\/\d{2}\/\d{4}/', $string, $matches);
        if (isset($matches[0])) {
            $date = $matches[0];
            return $date;
        } else {
            return null;
        }
    }
    public function getNoteCounts($task, $note) {
        if($note){
            $badge = $this->updateBadgeField($task->badge, 'Task Notes', $note, $task->id);
            $task->update(['badge' => $badge]);
        }
    }
    public function updateBadgeField($badge, $typeName, $note, $notable_id=null) {
        $badgeNew = $badge;
        if($notable_id){
            $badgeNew['all'][$typeName]['count'] =  Note::where('notable_id', $notable_id)->count();
        }
        else{
            $badgeNew['all'][$typeName]['count'] +=1;
        }
        $badgeNew['all'][$typeName]['updated_at'] = Carbon::parse($note->updated_at)->toDateTimeString();
        $badgeNew['all']['updated_at'] = Carbon::now()->toDateTimeString();
        if(Arr::has($badgeNew, Auth::user()->id) && Arr::has($badge[Auth::user()->id], $typeName)){
            if($notable_id)
                $badgeNew[Auth::user()->id][$typeName]['count'] = Note::where(['notable_id' =>  $notable_id, 'user_id'=>Auth::user()->id])->count();
            else
                $badgeNew[Auth::user()->id][$typeName]['count'] += 1;
            $badgeNew[Auth::user()->id][$typeName]['updated_at'] = Carbon::parse($note->updated_at)->toDateTimeString();
        } else {
            $badgeNew[Auth::user()->id][$typeName]['count'] = 1;
            $badgeNew[Auth::user()->id][$typeName]['updated_at'] = Carbon::parse($note->updated_at)->toDateTimeString();
            $badgeNew[Auth::user()->id]['updated_at'] = Carbon::now()->toDateTimeString();
        }

        return $badgeNew;
    }
    public function checkDuplicateNote($message, $userId, $taskId) {
        $note = Note::where('notable_id', $taskId)
                ->where('notable_type', 'like', '%Task%')
                ->where('user_id',$userId)
                ->where('message', $message)->first();
        if($note) {
            return true;
        }else {
            return false;
        }
    }
}