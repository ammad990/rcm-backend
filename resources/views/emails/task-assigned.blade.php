@component('mail::message')
    **Hey {{$owner->first_name}},**
    <br/>
    You've got a **new Task in your [Inbox]({{env('APP_CLIENT_URL').'/pages/inbox'}})** that was assigned to you:
    <br/>
    <p class="separator-line">&nbsp;</p>
    **[{{ucwords(strtolower($resident->first_name))}}, {{ucwords(strtolower($resident->last_name))}}]({{env('APP_CLIENT_URL').'/pages/residents/'.$resident->id}}) {{$resident->resident_id}}**
    <span class="font-size-small text-gray">
        ⋅{{$resident->facility->name}} @if($resident->facility->code)
            ({{$resident->facility->code}})
        @endif
        @if($owner->parent_users->isNotEmpty())
            ⋅{{$resident->company->name}} ({{$resident->company->external_id}})
        @endif
    </span>
    @if($balance)
        <br/>
        payer: ***{{$payer->desc}}***     AR: ***${{number_format($balance->total, 2)}}***
    @endIf
    <br/>
    <br/>
    <p class="separator-line">&nbsp;</p>
    @component('mail::taskInfo', [
     'taskName' => $task->name,
     'taskDescription' => strip_tags($task->description),
     'dueDate' => $task->due_date,
     'workflow' => $workflow ? $workflow->name.' workflow, task '.$task->order .' of '.$workflow->tasks()->count() : null ])
    @endcomponent
    <p class="separator-line">&nbsp;</p>
    <div class="text-center"><b>To get started</b></div>
    @component('mail::buttonsRow', [
         'buttonFirstUrl' => env('APP_CLIENT_URL').'/pages/inbox;id='.$task->id. '?company_id=' . $resident->company->external_id,
         'buttonFirstName' => 'My Inbox',
         'buttonSecondUrl' => env('APP_CLIENT_URL').'/pages/residents;id='.$resident->id . '?company_id=' . $resident->company->external_id,
         'buttonSecondName' => 'Resident Details for '.$resident->first_name.', '.$resident->last_name.' '.$resident->resident_id,
         'color' => 'green'])
    @endcomponent
    <p class="separator-line">&nbsp;</p>
    <br/>
    @if($workflow)
        <b>Questions about this Workflow?</b><br>
        This Workflow was originally created by: {{$creator->first_name}} {{$creator->last_name}} ({{$creator->email}})
        <br>
    @endIf
    <br/>
    <b>For general questions contact {{$emailTemplate->from_email}}</b>
    <br/><br/>
    <b>Thanks,</b>
    <br/>
    <b>The Team at {{config('app.name')}}</b>
    <br>
    <br>
    <br>
@endcomponent
