@component('mail::message')
    **Hey {{$owner->first_name}},**
    <br/>
    You've got a **new Task in your [Inbox]({{env('APP_CLIENT_URL').'/pages/inbox'}})** that was assigned to you:
    <br/>
    <p class="separator-line">&nbsp;</p>
    <span class="font-size-small text-gray">
        {{$resident->facility->name}} @if($resident->facility->code)
            ({{$resident->facility->code}})
        @endif
        @if($owner->parent_users->isNotEmpty())
            ⋅{{$resident->company->name}} ({{$resident->company->external_id}})
        @endif
    </span>
    @if($balance)
        <br/>
        payer: ***{{$payer->desc}}***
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
    @component('mail::button', [
        'url' => env('APP_CLIENT_URL').'/pages/inbox;id='.$task->id. '?company_id=' . $resident->company->external_id,
        'color' => 'green'
    ])
        My Inbox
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
